<?php

namespace App\Services\Payments;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AzamPayGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'azampay';
    }

    public function label(): string
    {
        return 'AzamPay (mobile money & card)';
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.providers.azampay.client_id'))
            && filled(config('payments.providers.azampay.client_secret'));
    }

    public function initiate(Donation $donation): PaymentInitiation
    {
        $this->ensureConfigured();

        $base = rtrim((string) config('payments.providers.azampay.base_url'), '/');

        $response = Http::withToken($this->token())
            ->acceptJson()
            ->post($base.'/azampay/mno/checkout', [
                'accountNumber' => $donation->donor_phone ?: '0000000000',
                'amount' => (string) $donation->amount,
                'currency' => $donation->currency,
                'externalId' => $donation->reference,
                'provider' => config('payments.providers.azampay.provider', 'Mpesa'),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('AzamPay rejected the payment request: '.$response->body());
        }

        $data = $response->json('data') ?? $response->json();

        return new PaymentInitiation(
            status: 'pending',
            redirectUrl: $data['redirectUrl'] ?? null,
            providerReference: $data['reference'] ?? $data['transactionId'] ?? null,
            message: $data['message'] ?? null,
            payload: $data,
        );
    }

    public function verifyWebhook(Request $request): PaymentEvent
    {
        $secret = (string) config('payments.providers.azampay.webhook_secret');
        $signature = (string) $request->header('X-AzamPay-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        $valid = $secret !== '' && hash_equals($expected, $signature);

        $payload = $request->all();
        $status = strtolower((string) ($payload['status'] ?? $payload['paymentStatus'] ?? 'pending'));

        return new PaymentEvent(
            eventId: (string) ($payload['transactionId'] ?? $payload['externalId'] ?? uniqid('azam-', true)),
            providerReference: $payload['reference'] ?? $payload['transactionId'] ?? $payload['externalId'] ?? null,
            status: in_array($status, ['success', 'successful', 'completed', 'confirmed', 'paid'], true) ? 'confirmed' : $status,
            amount: isset($payload['amount']) ? (float) $payload['amount'] : null,
            currency: $payload['currency'] ?? null,
            payload: $payload,
            signatureValid: $valid,
        );
    }

    protected function token(): string
    {
        return Cache::remember('azampay.token', 3000, function () {
            $base = rtrim((string) config('payments.providers.azampay.base_url'), '/');

            $response = Http::acceptJson()->post($base.'/AppRegistration/Authentication/Login', [
                'clientId' => config('payments.providers.azampay.client_id'),
                'clientSecret' => config('payments.providers.azampay.client_secret'),
                'appName' => config('payments.providers.azampay.app_name'),
            ]);

            if (! $response->successful()) {
                throw new RuntimeException('Unable to authenticate with AzamPay.');
            }

            return (string) ($response->json('data.accessToken') ?? $response->json('accessToken'));
        });
    }

    protected function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('AzamPay is not configured. Add credentials in the environment file.');
        }
    }
}
