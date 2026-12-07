<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\DonationReceipt;
use App\Models\Donor;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\PaymentAttempt;
use App\Models\RecurringCommitment;
use App\Models\Volunteer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->donations();
        $this->donors();
        $this->enquiries();
    }

    protected function donations(): void
    {
        $campaigns = Campaign::query()->pluck('id', 'slug');

        $donors = [
            ['name' => 'Asha Juma', 'email' => 'asha.juma@example.com', 'phone' => '+255712000001', 'type' => 'individual'],
            ['name' => 'Daniel Mushi', 'email' => 'daniel.mushi@example.com', 'phone' => '+255712000002', 'type' => 'individual'],
            ['name' => 'Kilimanjaro Coffee Ltd', 'email' => 'csr@kilimanjaro-coffee.example', 'phone' => '+255712000003', 'type' => 'organisation', 'organisation_name' => 'Kilimanjaro Coffee Ltd'],
            ['name' => 'Sarah Kimaro', 'email' => 'sarah.kimaro@example.com', 'phone' => '+255712000004', 'type' => 'individual'],
            ['name' => 'Coastal Trading Group', 'email' => 'giving@coastal-trading.example', 'phone' => '+255712000005', 'type' => 'organisation', 'organisation_name' => 'Coastal Trading Group'],
            ['name' => 'Anonymous Supporter', 'email' => 'supporter@example.com', 'phone' => null, 'type' => 'individual', 'is_anonymous' => true],
            ['name' => 'Neema Mwita', 'email' => 'neema.mwita@example.com', 'phone' => '+255712000006', 'type' => 'individual'],
            ['name' => 'Tanzania Diaspora Friends', 'email' => 'friends@diaspora.example', 'phone' => null, 'type' => 'organisation', 'organisation_name' => 'Tanzania Diaspora Friends'],
        ];

        $donorModels = [];

        foreach ($donors as $data) {
            $donorModels[] = Donor::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    ...$data,
                    'country' => 'TZ',
                    'locale' => 'en',
                    'is_anonymous' => $data['is_anonymous'] ?? false,
                ],
            );
        }

        $entries = [
            [0, 'restore-a-hectare', 100000, 'once', 'azampay', 'confirmed', 8],
            [1, 'clean-rivers-initiative', 50000, 'monthly', 'clickpesa', 'confirmed', 15],
            [2, 'restore-a-hectare', 500000, 'once', 'manual', 'confirmed', 24],
            [3, 'trees-for-mbezi-schools', 25000, 'once', 'azampay', 'confirmed', 33],
            [4, 'wazo-waste-to-value', 250000, 'once', 'manual', 'confirmed', 46],
            [5, 'restore-a-hectare', 10000, 'monthly', 'clickpesa', 'confirmed', 58],
            [6, 'clean-rivers-initiative', 75000, 'once', 'azampay', 'confirmed', 74],
            [7, 'trees-for-mbezi-schools', 100000, 'once', 'manual', 'confirmed', 89],
            [0, 'clean-rivers-initiative', 20000, 'once', 'manual', 'pending', 2],
            [3, 'restore-a-hectare', 50000, 'once', 'azampay', 'failed', 6],
        ];

        $receiptSequence = 1;

        foreach ($entries as [$donorIndex, $campaignSlug, $amount, $frequency, $provider, $status, $daysAgo]) {
            $donor = $donorModels[$donorIndex];
            $campaign = Campaign::query()->where('slug', $campaignSlug)->first();
            $reference = 'GB-'.now()->subDays($daysAgo)->format('Ymd').'-'.strtoupper(Str::random(6));

            $donation = Donation::query()->create([
                'reference' => $reference,
                'campaign_id' => $campaign?->id,
                'donor_id' => $donor->id,
                'donor_name' => $donor->name,
                'donor_email' => $donor->email,
                'donor_phone' => $donor->phone,
                'is_anonymous' => $donor->is_anonymous,
                'amount' => $amount,
                'currency' => 'TZS',
                'frequency' => $frequency,
                'status' => $status,
                'provider' => $provider,
                'provider_reference' => $status === 'confirmed' ? strtoupper($provider).'-'.Str::upper(Str::random(10)) : null,
                'message' => $donorIndex === 2 ? 'Supporting restoration of degraded land in Dar es Salaam.' : null,
                'locale' => 'en',
                'receipt_number' => $status === 'confirmed' ? sprintf('GB-RCPT-%s-%05d', now()->year, $receiptSequence) : null,
                'confirmed_at' => $status === 'confirmed' ? now()->subDays($daysAgo) : null,
                'verified_by' => $status === 'confirmed' ? 3 : null,
                'created_at' => now()->subDays($daysAgo),
            ]);

            if ($status === 'confirmed') {
                DonationReceipt::query()->create([
                    'donation_id' => $donation->id,
                    'number' => $donation->receipt_number,
                    'issued_at' => $donation->confirmed_at,
                    'emailed_at' => $donation->confirmed_at,
                ]);

                if ($frequency === 'monthly') {
                    RecurringCommitment::query()->create([
                        'donation_id' => $donation->id,
                        'donor_id' => $donor->id,
                        'campaign_id' => $donation->campaign_id,
                        'amount' => $amount,
                        'currency' => 'TZS',
                        'frequency' => 'monthly',
                        'next_charge_at' => now()->addMonth(),
                        'status' => 'active',
                    ]);
                }

                $receiptSequence++;
            }

            PaymentAttempt::query()->create([
                'donation_id' => $donation->id,
                'provider' => $provider,
                'provider_reference' => $donation->provider_reference,
                'status' => match ($status) {
                    'confirmed' => 'completed',
                    'failed' => 'failed',
                    default => 'pending',
                },
                'idempotency_key' => (string) Str::uuid(),
                'response_payload' => ['message' => 'Seeded demo payment attempt.'],
                'error' => $status === 'failed' ? 'Gateway declined the payment.' : null,
                'initiated_at' => now()->subDays($daysAgo),
                'completed_at' => $status === 'confirmed' ? now()->subDays($daysAgo) : null,
            ]);
        }

        foreach (Campaign::query()->get() as $campaign) {
            $campaign->update([
                'raised_amount' => (float) $campaign->confirmedDonations()->sum('amount'),
            ]);
        }
    }

    protected function donors(): void
    {
        $subscribers = [
            ['email' => 'restore@example.com', 'name' => 'Restoration Supporter'],
            ['email' => 'habari@example.com', 'name' => 'Habari Reader'],
            ['email' => 'community@example.com', 'name' => 'Community Friend'],
        ];

        foreach ($subscribers as $subscriber) {
            NewsletterSubscriber::query()->updateOrCreate(
                ['email' => $subscriber['email']],
                [...$subscriber, 'locale' => 'en', 'is_active' => true, 'token' => Str::random(64), 'subscribed_at' => now()],
            );
        }
    }

    protected function enquiries(): void
    {
        $volunteers = [
            ['first_name' => 'Joan', 'last_name' => 'Mkumbo', 'email' => 'joan.mkumbo@example.com', 'phone' => '+255713000001', 'location' => 'Mbezi Juu', 'skills' => ['nursery work', 'community organising'], 'availability' => 'Weekends', 'status' => 'pending'],
            ['first_name' => 'Peter', 'last_name' => 'Massawe', 'email' => 'peter.massawe@example.com', 'phone' => '+255713000002', 'location' => 'Morogoro', 'skills' => ['monitoring', 'photography'], 'availability' => 'Weekdays', 'status' => 'approved'],
            ['first_name' => 'Zawadi', 'last_name' => 'Lukas', 'email' => 'zawadi.lukas@example.com', 'phone' => '+255713000003', 'location' => 'Wazo', 'skills' => ['waste sorting', 'data entry'], 'availability' => 'Mornings', 'status' => 'pending'],
        ];

        foreach ($volunteers as $volunteer) {
            Volunteer::query()->updateOrCreate(
                ['email' => $volunteer['email']],
                [
                    ...$volunteer,
                    'preferred_activities' => ['tree planting', 'community education'],
                    'consent' => true,
                ],
            );
        }

        PartnershipEnquiry::query()->updateOrCreate(
            ['email' => 'partnerships@example.org', 'organisation_name' => 'East Africa Green Fund'],
            [
                'contact_name' => 'Linda Mwansasu',
                'phone' => '+255714000001',
                'type' => 'development',
                'message' => 'We are interested in co-funding riverbank restoration and would like to discuss a multi-year partnership.',
                'status' => 'new',
            ],
        );

        PartnershipEnquiry::query()->updateOrCreate(
            ['email' => 'csr@example.co.tz', 'organisation_name' => 'Coastal Industries'],
            [
                'contact_name' => 'Hassan Rajab',
                'phone' => '+255714000002',
                'type' => 'corporate',
                'message' => 'Our company would like to support a school environmental programme as part of our CSR strategy.',
                'status' => 'reviewing',
            ],
        );

        ContactMessage::query()->updateOrCreate(
            ['email' => 'resident@example.com', 'subject' => 'Illegal dumping near our street'],
            [
                'name' => 'Mariam Said',
                'phone' => '+255715000001',
                'message' => 'There is new illegal dumping near our street in Mbezi. Can GREEN BREATH advise on how the community can respond safely?',
                'category' => 'restoration',
                'status' => 'new',
            ],
        );

        ContactMessage::query()->updateOrCreate(
            ['email' => 'teacher@example.com', 'subject' => 'School environmental club request'],
            [
                'name' => 'Mr. Mwakyusa',
                'phone' => '+255715000002',
                'message' => 'Our school would like to start an environmental club. Please share guidance and possible support.',
                'category' => 'general',
                'status' => 'read',
            ],
        );
    }
}
