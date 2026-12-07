<?php

namespace App\Services\Payments;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ClickPesaGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'clickpesa';
    }

    public function label(): string
    {
        return 'ClickPesa (mobile money)';
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.providers.clickpesa.client_id'))
            && filled(config('payments.providers.clickpesa.client_secret'));
    }

    public function initiate(Donation $donation): PaymentInitiation
    {
        $this->ensureConfigured();

        $base = rtrim((string) config('payments.providers.clickpesa.base_url'), '/');

        $response = Http::withToken($this->token())
            ->acceptJson()
            ->post($base.'/api/v1/payments', [
                'amount' => (string) $donation->amount,
                'currency' => $donation->currency,
                'phoneNumber' => $donation->donor_phone,
                'reference' => $donation->reference,
                'description' => 'Donation to GREEN BREATH',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('ClickPesa rejected the payment request: '.$response->body());
        }

        $data = $response->json('data') ?? $response->json();

        return new PaymentInitiation(
            status: 'pending',
            redirectUrl: $data['paymentUrl'] ?? $data['redirectUrl'] ?? null,
            providerReference: $data['id'] ?? $data['reference'] ?? null,
            message: $data['message'] ?? null,
            payload: $data,
        );
    }

    public function verifyWebhook(Request $request): PaymentEvent
    {
        $secret = (string) config('payments.providers.clickpesa.webhook_secret');
        $signature = (string) $request->header('X-ClickPesa-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        $valid = $secret !== '' && hash_equals($expected, $signature);

        $payload = $request->all();
        $status = strtolower((string) ($payload['status'] ?? 'pending'));

        return new PaymentEvent(
            eventId: (string) ($payload['id'] ?? $payload['transactionId'] ?? uniqid('click-', true)),
            providerReference: $payload['reference'] ?? $payload['id'] ?? null,
            status: in_array($status, ['success', 'successful', 'completed', 'confirmed', 'paid'], true) ? 'confirmed' : $status,
            amount: isset($payload['amount']) ? (float) $payload['amount'] : null,
            currency: $payload['currency'] ?? null,
            payload: $payload,
            signatureValid: $valid,
        );
    }

    protected function token(): string
    {
        return Cache::remember('clickpesa.token', 3000, function () {
            $base = rtrim((string) config('payments.providers.clickpesa.base_url'), '/');

            $response = Http::asForm()->post($base.'/api/v1/token', [
                'client_id' => config('payments.providers.clickpesa.client_id'),
                'client_secret' => config('payments.providers.clickpesa.client_secret'),
                'grant_type' => 'client_credentials',
            ]);

            if (! $response->successful()) {
                throw new RuntimeException('Unable to authenticate with ClickPesa.');
            }

            return (string) ($response->json('access_token') ?? $response->json('data.access_token'));
        });
    }

    protected function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('ClickPesa is not configured. Add credentials in the environment file.');
        }
    }
}
