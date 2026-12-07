<?php

namespace App\Services\Payments;

use App\Models\Donation;
use Illuminate\Http\Request;

interface PaymentGateway
{
    public function key(): string;

    public function label(): string;

    public function isConfigured(): bool;

    public function initiate(Donation $donation): PaymentInitiation;

    public function verifyWebhook(Request $request): PaymentEvent;
}
