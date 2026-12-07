<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class DonationController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $this->authorize('viewAny', Donation::class);

        $query = Donation::query()->with(['campaign', 'donor']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('reference', 'like', "%{$search}%")
                ->orWhere('donor_name', 'like', "%{$search}%")
                ->orWhere('donor_email', 'like', "%{$search}%")
                ->orWhere('donor_phone', 'like', "%{$search}%"));
        }

        foreach (['status', 'provider', 'campaign_id', 'frequency'] as $filter) {
            if (filled($request->query($filter))) {
                $query->where($filter, $request->query($filter));
            }
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $records = $query->latest()->paginate(20)->withQueryString()->through(fn (Donation $donation) => [
            'id' => $donation->id,
            'reference' => $donation->reference,
            'donor' => $donation->displayDonorName(),
            'email' => $donation->donor_email,
            'amount' => (float) $donation->amount,
            'currency' => $donation->currency,
            'status' => $donation->status,
            'provider' => $donation->provider,
            'frequency' => $donation->frequency,
            'campaign' => $donation->campaign?->t('title'),
            'created_at' => $donation->created_at?->format('d M Y H:i'),
            'show_url' => route('admin.donations.show', $donation),
        ]);

        return Inertia::render('admin/donations/index', [
            'records' => $records,
            'filters' => $request->only(['q', 'status', 'provider', 'campaign_id', 'frequency', 'from', 'to']),
            'campaigns' => Campaign::query()->orderBy('slug')->get()
                ->map(fn ($campaign) => ['value' => $campaign->id, 'label' => $campaign->t('title')]),
            'statuses' => Donation::STATUSES,
            'summary' => [
                'confirmed' => (float) Donation::query()->confirmed()->sum('amount'),
                'pending' => (float) Donation::query()->where('status', 'pending')->sum('amount'),
                'refunded' => (float) Donation::query()->where('status', 'refunded')->sum('amount'),
            ],
            'canExport' => auth()->user()->can('donations.export'),
        ]);
    }

    public function show(Donation $donation): InertiaResponse
    {
        $this->authorize('view', $donation);

        $donation->load(['campaign', 'donor', 'attempts' => fn ($query) => $query->latest(), 'receipt', 'refunds', 'verifier']);

        return Inertia::render('admin/donations/show', [
            'donation' => [
                'id' => $donation->id,
                'reference' => $donation->reference,
                'donor_name' => $donation->donor_name,
                'donor_email' => $donation->donor_email,
                'donor_phone' => $donation->donor_phone,
                'is_anonymous' => $donation->is_anonymous,
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'frequency' => $donation->frequency,
                'status' => $donation->status,
                'provider' => $donation->provider,
                'provider_reference' => $donation->provider_reference,
                'message' => $donation->message,
                'receipt_number' => $donation->receipt_number,
                'confirmed_at' => $donation->confirmed_at?->format('d M Y H:i'),
                'created_at' => $donation->created_at?->format('d M Y H:i'),
                'verified_by' => $donation->verifier?->name,
                'campaign' => $donation->campaign ? [
                    'title' => $donation->campaign->t('title'),
                    'url' => route('admin.campaigns.edit', $donation->campaign),
                ] : null,
                'donor_url' => $donation->donor ? route('admin.donors.show', $donation->donor) : null,
            ],
            'attempts' => $donation->attempts->map(fn ($attempt) => [
                'provider' => $attempt->provider,
                'status' => $attempt->status,
                'provider_reference' => $attempt->provider_reference,
                'error' => $attempt->error,
                'created_at' => $attempt->created_at?->format('d M Y H:i'),
            ]),
            'refunds' => $donation->refunds->map(fn ($refund) => [
                'amount' => (float) $refund->amount,
                'reason' => $refund->reason,
                'status' => $refund->status,
                'created_at' => $refund->created_at?->format('d M Y H:i'),
                'approved_at' => $refund->approved_at?->format('d M Y H:i'),
            ]),
            'receipt' => $donation->receipt ? [
                'number' => $donation->receipt->number,
                'issued_at' => $donation->receipt->issued_at?->format('d M Y H:i'),
                'emailed_at' => $donation->receipt->emailed_at?->format('d M Y H:i'),
            ] : null,
            'canConfirm' => auth()->user()->can('donations.finance') && $donation->status === 'pending',
            'canRefund' => auth()->user()->can('donations.finance') && $donation->status === 'confirmed',
        ]);
    }

    public function confirm(Request $request, Donation $donation, DonationService $donations)
    {
        $this->authorize('finance', $donation);

        $donations->confirm($donation, $request->user(), 'manual reconciliation');

        return back()->with('success', 'Donation '.$donation->reference.' confirmed and receipt issued.');
    }

    public function refund(Request $request, Donation $donation, DonationService $donations)
    {
        $this->authorize('finance', $donation);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:'.$donation->amount],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $donations->refund($donation, (float) $validated['amount'], $validated['reason'], $request->user());
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Refund recorded and reconciled.');
    }

    public function export(Request $request)
    {
        $this->authorize('export', Donation::class);

        $query = Donation::query()->with('campaign');

        foreach (['status', 'provider', 'campaign_id', 'frequency'] as $filter) {
            if (filled($request->query($filter))) {
                $query->where($filter, $request->query($filter));
            }
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $filename = 'greenbreath-donations-'.now()->format('Ymd-His').'.csv';

        return Response::streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Reference', 'Date', 'Donor', 'Email', 'Amount', 'Currency', 'Frequency', 'Status', 'Provider', 'Campaign', 'Receipt']);

            $query->chunk(500, function ($donations) use ($handle) {
                foreach ($donations as $donation) {
                    fputcsv($handle, [
                        $donation->reference,
                        $donation->created_at?->toDateTimeString(),
                        $donation->displayDonorName(),
                        $donation->donor_email,
                        $donation->amount,
                        $donation->currency,
                        $donation->frequency,
                        $donation->status,
                        $donation->provider,
                        $donation->campaign?->t('title'),
                        $donation->receipt_number,
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
