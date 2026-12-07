<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\DonationReceipt;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\DonationService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Mail::fake();
    }

    protected function campaign(array $overrides = []): Campaign
    {
        return Campaign::create([
            'slug' => 'restore-a-hectare',
            'title' => ['en' => 'Restore a Hectare', 'sw' => 'Rejesha Hekta'],
            'goal_amount' => 1000000,
            'raised_amount' => 0,
            'currency' => 'TZS',
            'presets' => [10000, 25000, 50000],
            'is_active' => true,
            'is_featured' => true,
            ...$overrides,
        ]);
    }

    public function test_manual_donation_creates_pending_donation_and_attempt(): void
    {
        $campaign = $this->campaign();

        $response = $this->post('/donate', [
            'name' => 'Asha Juma',
            'email' => 'asha@example.com',
            'phone' => '+255700000000',
            'donor_type' => 'individual',
            'amount' => 25000,
            'frequency' => 'once',
            'campaign_id' => $campaign->id,
            'provider' => 'manual',
            'is_anonymous' => false,
            'terms' => true,
        ]);

        $donation = Donation::query()->firstOrFail();

        $this->assertSame('pending', $donation->status);
        $this->assertSame('25000.00', $donation->amount);
        $response->assertRedirect(route('donations.status', $donation->reference));

        $this->assertDatabaseHas('payment_attempts', ['donation_id' => $donation->id, 'provider' => 'manual']);

        $this->get(route('donations.status', $donation->reference))
            ->assertOk()
            ->assertInertia(fn ($inertia) => $inertia->component('public/donate/status')->where('donation.status', 'pending'));
    }

    public function test_confirmation_issues_receipt_updates_campaign_and_is_idempotent(): void
    {
        $campaign = $this->campaign();
        $donation = Donation::create([
            'reference' => 'GB-TEST-0001',
            'campaign_id' => $campaign->id,
            'donor_name' => 'Asha Juma',
            'donor_email' => null,
            'amount' => 50000,
            'currency' => 'TZS',
            'frequency' => 'once',
            'status' => 'pending',
            'provider' => 'manual',
        ]);

        $service = app(DonationService::class);
        $service->confirm($donation, null, 'test');
        $service->confirm($donation->fresh(), null, 'test');

        $donation->refresh();

        $this->assertSame('confirmed', $donation->status);
        $this->assertNotNull($donation->receipt_number);
        $this->assertSame(1, DonationReceipt::query()->where('donation_id', $donation->id)->count());
        $this->assertSame('50000.00', $campaign->fresh()->raised_amount);
        $this->assertDatabaseHas('audit_logs', ['action' => 'donation.confirmed']);
    }

    public function test_finance_officer_can_refund_a_confirmed_donation(): void
    {
        $finance = User::query()->where('email', 'finance@greenbreath.org')->firstOrFail();
        $campaign = $this->campaign(['raised_amount' => 50000]);

        $donation = Donation::create([
            'reference' => 'GB-TEST-0002',
            'campaign_id' => $campaign->id,
            'donor_name' => 'Daniel Mushi',
            'amount' => 50000,
            'currency' => 'TZS',
            'frequency' => 'once',
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'provider' => 'manual',
        ]);

        $this->actingAs($finance)->post(route('admin.donations.refund', $donation), [
            'amount' => 50000,
            'reason' => 'Duplicate donation',
        ])->assertRedirect();

        $this->assertSame('refunded', $donation->fresh()->status);
        $this->assertSame('0.00', $campaign->fresh()->raised_amount);
        $this->assertDatabaseHas('refunds', ['donation_id' => $donation->id, 'status' => 'processed']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'donation.refunded']);
    }

    public function test_verified_webhook_confirms_donation_and_duplicate_events_are_safe(): void
    {
        config([
            'payments.providers.azampay.webhook_secret' => 'test-secret',
        ]);

        $donation = Donation::create([
            'reference' => 'GB-WEBHOOK-0001',
            'donor_name' => 'Webhook Donor',
            'amount' => 15000,
            'currency' => 'TZS',
            'frequency' => 'once',
            'status' => 'pending',
            'provider' => 'azampay',
        ]);

        $payload = [
            'transactionId' => 'TX-100',
            'reference' => $donation->reference,
            'amount' => 15000,
            'currency' => 'TZS',
            'status' => 'success',
        ];

        $body = json_encode($payload);
        $signature = hash_hmac('sha256', $body, 'test-secret');

        $this->call('POST', '/webhooks/payments/azampay', [], [], [], [
            'HTTP_X-AzamPay-Signature' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertOk();

        $this->assertSame('confirmed', $donation->fresh()->status);
        $this->assertSame(1, WebhookEvent::query()->count());

        $this->call('POST', '/webhooks/payments/azampay', [], [], [], [
            'HTTP_X-AzamPay-Signature' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertOk();

        $this->assertSame(1, WebhookEvent::query()->count());
        $this->assertSame(1, DonationReceipt::query()->where('donation_id', $donation->id)->count());
    }

    public function test_invalid_webhook_signature_is_rejected(): void
    {
        config(['payments.providers.azampay.webhook_secret' => 'test-secret']);

        $this->call('POST', '/webhooks/payments/azampay', [], [], [], [
            'HTTP_X-AzamPay-Signature' => 'invalid',
            'CONTENT_TYPE' => 'application/json',
        ], json_encode(['transactionId' => 'TX-1', 'status' => 'success']))->assertStatus(401);

        $this->assertSame('invalid_signature', WebhookEvent::query()->firstOrFail()->status);
    }
}
