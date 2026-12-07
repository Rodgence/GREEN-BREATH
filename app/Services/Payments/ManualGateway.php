<?php

namespace App\Services\Payments;

use App\Models\Donation;
use Illuminate\Http\Request;

class ManualGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'manual';
    }

    public function label(): string
    {
        return 'Bank transfer / Mobile money (manual confirmation)';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function initiate(Donation $donation): PaymentInitiation
    {
        $instructions = 'Please transfer '.number_format((float) $donation->amount).' '.$donation->currency
            .' using the reference '.$donation->reference.'. Our finance team will confirm your donation within one working day.';

        return new PaymentInitiation('pending', null, $donation->reference, $instructions);
    }

    public function verifyWebhook(Request $request): PaymentEvent
    {
        throw new \RuntimeException('Manual payments are confirmed by an authorised finance officer.');
    }
}
