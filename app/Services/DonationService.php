<?php

namespace App\Services;

use App\Mail\DonationReceiptMail;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\PaymentAttempt;
use App\Models\RecurringCommitment;
use App\Models\Refund;
use App\Models\User;
use App\Services\Payments\GatewayManager;
use App\Services\Payments\PaymentInitiation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class DonationService
{
    public function __construct(
        protected GatewayManager $gateways,
        protected ReceiptService $receipts,
    ) {}

    public function create(array $data, Request $request): Donation
    {
        return DB::transaction(function () use ($data, $request) {
            $email = strtolower(trim((string) ($data['email'] ?? '')));
            $amount = (float) str_replace([',', ' '], '', (string) $data['amount']);
            $campaign = filled($data['campaign_id'] ?? null)
                ? Campaign::query()->where('is_active', true)->find($data['campaign_id'])
                : null;

            $donor = null;

            if ($email !== '') {
                $donor = Donor::query()->firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $data['name'] ?? 'Supporter',
                        'organisation_name' => $data['organisation_name'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'type' => ($data['donor_type'] ?? 'individual') === 'organisation' ? 'organisation' : 'individual',
                        'country' => $data['country'] ?? 'TZ',
                        'locale' => $data['locale'] ?? app()->getLocale(),
                        'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                    ],
                );

                $donor->update([
                    'phone' => $data['phone'] ?? $donor->phone,
                    'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                ]);
            }

            return Donation::create([
                'reference' => Donation::generateReference(),
                'campaign_id' => $campaign?->id,
                'donor_id' => $donor?->id,
                'donor_name' => $data['name'] ?? 'Supporter',
                'donor_email' => $email ?: null,
                'donor_phone' => $data['phone'] ?? null,
                'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                'amount' => $amount,
                'currency' => $campaign?->currency ?? config('payments.currency', 'TZS'),
                'frequency' => ($data['frequency'] ?? 'once') === 'monthly' ? 'monthly' : 'once',
                'status' => 'pending',
                'provider' => $data['provider'] ?? config('payments.default', 'manual'),
                'message' => $data['message'] ?? null,
                'locale' => $data['locale'] ?? app()->getLocale(),
                'ip_address' => $request->ip(),
            ]);
        });
    }

    public function initiate(Donation $donation): PaymentInitiation
    {
        $gateway = $this->gateways->gateway($donation->provider);

        $attempt = PaymentAttempt::create([
            'donation_id' => $donation->id,
            'provider' => $donation->provider,
            'status' => 'pending',
            'idempotency_key' => (string) Str::uuid(),
            'initiated_at' => now(),
        ]);

        try {
            $result = $gateway->initiate($donation);

            $attempt->update([
                'provider_reference' => $result->providerReference,
                'status' => $result->status,
                'response_payload' => [...$result->payload, 'message' => $result->message],
                'completed_at' => $result->status === 'completed' ? now() : null,
            ]);

            $donation->update(['provider_reference' => $result->providerReference ?? $donation->provider_reference]);

            return $result;
        } catch (Throwable $exception) {
            $attempt->update(['status' => 'failed', 'error' => $exception->getMessage()]);

            return new PaymentInitiation('failed', null, null, $exception->getMessage());
        }
    }

    public function confirm(Donation $donation, ?User $verifiedBy = null, string $source = 'system', ?string $providerReference = null): Donation
    {
        if ($donation->status === 'confirmed') {
            return $donation;
        }

        DB::transaction(function () use ($donation, $verifiedBy, $source, $providerReference) {
            $locked = Donation::query()->lockForUpdate()->findOrFail($donation->id);

            if ($locked->status === 'confirmed') {
                return;
            }

            $locked->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'verified_by' => $verifiedBy?->id,
                'provider_reference' => $providerReference ?: $locked->provider_reference,
            ]);

            if ($locked->campaign_id) {
                Campaign::query()->whereKey($locked->campaign_id)->increment('raised_amount', $locked->amount);
            }

            $this->receipts->issue($locked);

            if ($locked->frequency === 'monthly') {
                RecurringCommitment::create([
                    'donation_id' => $locked->id,
                    'donor_id' => $locked->donor_id,
                    'campaign_id' => $locked->campaign_id,
                    'amount' => $locked->amount,
                    'currency' => $locked->currency,
                    'frequency' => 'monthly',
                    'next_charge_at' => now()->addMonth(),
                    'status' => 'active',
                ]);
            }

            AuditLog::record('donation.confirmed', $locked, [], [
                'status' => 'confirmed',
                'source' => $source,
                'verified_by' => $verifiedBy?->id,
            ], 'Donation '.$locked->reference.' confirmed via '.$source);
        });

        $donation->refresh();
        $this->sendReceipt($donation);

        return $donation;
    }

    public function fail(Donation $donation, string $reason = 'Payment failed'): void
    {
        if ($donation->status !== 'pending') {
            return;
        }

        $donation->update(['status' => 'failed']);
        AuditLog::record('donation.failed', $donation, [], ['reason' => $reason], $reason);
    }

    public function refund(Donation $donation, float $amount, string $reason, User $approvedBy): Refund
    {
        if ($donation->status !== 'confirmed') {
            throw new \RuntimeException('Only confirmed donations can be refunded.');
        }

        if ($amount <= 0 || $amount > (float) $donation->amount) {
            throw new \RuntimeException('The refund amount is invalid.');
        }

        return DB::transaction(function () use ($donation, $amount, $reason, $approvedBy) {
            $refund = Refund::create([
                'donation_id' => $donation->id,
                'amount' => $amount,
                'reason' => $reason,
                'status' => 'processed',
                'requested_by' => auth()->id(),
                'approved_by' => $approvedBy->id,
                'approved_at' => now(),
                'processed_at' => now(),
            ]);

            if ($donation->campaign_id) {
                Campaign::query()->whereKey($donation->campaign_id)->decrement('raised_amount', $amount);
            }

            if ($amount >= (float) $donation->amount) {
                $donation->update(['status' => 'refunded']);
            }

            AuditLog::record('donation.refunded', $donation, [], [
                'amount' => $amount,
                'reason' => $reason,
                'approved_by' => $approvedBy->id,
            ], 'Refund of '.number_format($amount).' '.$donation->currency.' for '.$donation->reference);

            return $refund;
        });
    }

    public function sendReceipt(Donation $donation): void
    {
        if (! $donation->donor_email) {
            return;
        }

        try {
            Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation->loadMissing(['campaign', 'receipt'])));

            $donation->receipt?->update(['emailed_at' => now()]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
