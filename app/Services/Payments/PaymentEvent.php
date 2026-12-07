<?php

namespace App\Services\Payments;

class PaymentEvent
{
    public function __construct(
        public readonly string $eventId,
        public readonly ?string $providerReference,
        public readonly string $status,
        public readonly ?float $amount = null,
        public readonly ?string $currency = null,
        public readonly array $payload = [],
        public readonly bool $signatureValid = false,
    ) {}
}
