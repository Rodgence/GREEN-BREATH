<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\Payments\GatewayManager;
use App\Support\Presenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DonationController extends Controller
{
    public function index(GatewayManager $gateways): Response
    {
        $campaigns = Campaign::query()->active()->with('project')
            ->orderByDesc('is_featured')->latest()->get()
            ->map(fn ($campaign) => Presenter::campaign($campaign));

        return Inertia::render('public/donate/index', [
            'campaigns' => $campaigns,
            'providers' => $gateways->available(),
            'meta' => [
                'title' => 'Donate',
                'description' => 'Support GREEN BREATH through a one-time or monthly donation. Restore degraded land and renew livelihoods across Tanzania.',
            ],
        ]);
    }

    public function campaign(Campaign $campaign): Response
    {
        abort_unless($campaign->is_active, 404);

        $campaign->load('project');

        return Inertia::render('public/donate/index', [
            'campaigns' => [Presenter::campaign($campaign)],
            'selectedCampaign' => Presenter::campaign($campaign),
            'providers' => app(GatewayManager::class)->available(),
            'meta' => [
                'title' => 'Donate: '.$campaign->t('title'),
                'description' => $campaign->t('summary'),
                'image' => Presenter::image($campaign->image),
            ],
        ]);
    }

    public function store(Request $request, DonationService $donations)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'organisation_name' => ['nullable', 'string', 'max:180'],
            'donor_type' => ['required', 'in:individual,organisation'],
            'amount' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'frequency' => ['required', 'in:once,monthly'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'message' => ['nullable', 'string', 'max:1000'],
            'provider' => ['required', 'string', 'in:manual,azampay,clickpesa'],
            'is_anonymous' => ['boolean'],
            'terms' => ['accepted'],
        ]);

        $donation = $donations->create($validated, $request);
        $initiation = $donations->initiate($donation);

        if ($initiation->redirectUrl) {
            return Inertia::location($initiation->redirectUrl);
        }

        if ($initiation->status === 'failed') {
            return redirect()->route('donations.status', $donation->reference)
                ->with('error', $initiation->message ?: 'We could not start the payment. Please try again.');
        }

        return redirect()->route('donations.status', $donation->reference)
            ->with('success', 'Your donation has been recorded. Follow the payment instructions below.');
    }

    public function status(Donation $donation): Response
    {
        $donation->load(['campaign', 'receipt', 'attempts' => fn ($query) => $query->latest()]);
        $attempt = $donation->attempts->first();

        return Inertia::render('public/donate/status', [
            'donation' => [
                'reference' => $donation->reference,
                'status' => $donation->status,
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'frequency' => $donation->frequency,
                'donor_name' => $donation->is_anonymous ? 'Anonymous' : $donation->donor_name,
                'email' => $donation->donor_email,
                'campaign' => $donation->campaign ? [
                    'title' => $donation->campaign->t('title'),
                    'url' => route('donate.campaign', $donation->campaign->slug),
                ] : null,
                'receipt_number' => $donation->receipt_number,
                'confirmed_at' => $donation->confirmed_at?->format('d M Y H:i'),
                'created_at' => $donation->created_at?->format('d M Y H:i'),
                'provider' => $donation->provider,
                'instructions' => $donation->status === 'pending' && $attempt?->status === 'pending' ? ($attempt->response_payload['message'] ?? null) : null,
                'error' => $attempt?->error,
            ],
            'meta' => [
                'title' => 'Donation '.$donation->reference,
                'description' => 'Your GREEN BREATH donation status and receipt.',
            ],
        ]);
    }
}
