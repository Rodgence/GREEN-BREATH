<?php

namespace App\Services\Payments;

class PaymentInitiation
{
    public function __construct(
        public readonly string $status,
        public readonly ?string $redirectUrl = null,
        public readonly ?string $providerReference = null,
        public readonly ?string $message = null,
        public readonly array $payload = [],
    ) {}
}
