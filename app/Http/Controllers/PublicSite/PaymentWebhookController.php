<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\WebhookEvent;
use App\Services\DonationService;
use App\Services\Payments\GatewayManager;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, string $provider, GatewayManager $gateways, DonationService $donations)
    {
        try {
            $gateway = $gateways->gateway($provider);
            $event = $gateway->verifyWebhook($request);
        } catch (\Throwable $exception) {
            Log::warning('Payment webhook rejected', ['provider' => $provider, 'error' => $exception->getMessage()]);

            return response()->json(['status' => 'rejected'], 400);
        }

        try {
            $record = WebhookEvent::create([
                'provider' => $provider,
                'event_id' => $event->eventId,
                'signature_valid' => $event->signatureValid,
                'payload' => ['event' => $event->payload],
                'status' => 'received',
            ]);
        } catch (QueryException) {
            return response()->json(['status' => 'duplicate'], 200);
        }

        if (! $event->signatureValid) {
            $record->update(['status' => 'invalid_signature', 'error' => 'Signature verification failed']);

            return response()->json(['status' => 'invalid_signature'], 401);
        }

        $donation = Donation::query()
            ->where('reference', $event->providerReference)
            ->orWhere('provider_reference', $event->providerReference)
            ->first();

        if (! $donation) {
            $record->update(['status' => 'donation_not_found']);

            return response()->json(['status' => 'not_found'], 404);
        }

        if ($event->amount !== null && abs($event->amount - (float) $donation->amount) > 0.01) {
            $record->update(['status' => 'amount_mismatch', 'error' => 'Amount mismatch']);

            return response()->json(['status' => 'amount_mismatch'], 422);
        }

        if ($event->status === 'confirmed') {
            $donations->confirm($donation, null, 'webhook:'.$provider, $event->providerReference);
        } elseif (in_array($event->status, ['failed', 'cancelled'], true)) {
            $donations->fail($donation, 'Gateway reported '.$event->status);
        }

        $record->update(['status' => 'processed', 'processed_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}
