<?php

namespace App\Services\Payments;

use RuntimeException;

class GatewayManager
{
    public function __construct(
        protected ManualGateway $manual,
        protected AzamPayGateway $azamPay,
        protected ClickPesaGateway $clickPesa,
    ) {}

    public function gateway(?string $key = null): PaymentGateway
    {
        $key = $key ?: (string) config('payments.default', 'manual');

        return match ($key) {
            'manual' => $this->manual,
            'azampay' => $this->azamPay,
            'clickpesa' => $this->clickPesa,
            default => throw new RuntimeException("Unknown payment gateway [{$key}]."),
        };
    }

    public function available(): array
    {
        return collect([
            $this->manual,
            $this->azamPay,
            $this->clickPesa,
        ])->filter(fn (PaymentGateway $gateway) => $gateway->isConfigured())
            ->map(fn (PaymentGateway $gateway) => ['key' => $gateway->key(), 'label' => $gateway->label()])
            ->values()
            ->all();
    }
}
