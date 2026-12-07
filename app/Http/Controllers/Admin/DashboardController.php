<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\PartnershipEnquiry;
use App\Models\Project;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $confirmed = Donation::query()->confirmed();
        $monthly = (clone $confirmed)->where('confirmed_at', '>=', now()->startOfMonth())->sum('amount');

        $recentDonations = Donation::query()->with(['campaign', 'donor'])
            ->latest()->limit(8)->get()
            ->map(fn ($donation) => [
                'reference' => $donation->reference,
                'donor' => $donation->displayDonorName(),
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'status' => $donation->status,
                'campaign' => $donation->campaign?->t('title'),
                'created_at' => $donation->created_at?->format('d M Y H:i'),
                'url' => route('admin.donations.show', $donation),
            ]);

        $months = collect(range(5, 0))->map(function ($offset) {
            $date = now()->subMonths($offset);

            return [
                'label' => $date->format('M'),
                'total' => (float) Donation::query()->confirmed()
                    ->whereYear('confirmed_at', $date->year)
                    ->whereMonth('confirmed_at', $date->month)
                    ->sum('amount'),
            ];
        });

        return Inertia::render('admin/dashboard', [
            'stats' => [
                'confirmed_total' => (float) (clone $confirmed)->sum('amount'),
                'confirmed_month' => (float) $monthly,
                'pending_donations' => Donation::query()->where('status', 'pending')->count(),
                'active_projects' => Project::query()->where('status', 'active')->count(),
                'active_campaigns' => Campaign::query()->active()->count(),
                'volunteers_pending' => Volunteer::query()->where('status', 'pending')->count(),
                'partnerships_new' => PartnershipEnquiry::query()->where('status', 'new')->count(),
                'messages_new' => ContactMessage::query()->where('status', 'new')->count(),
                'articles_published' => Article::query()->published()->count(),
            ],
            'recentDonations' => $recentDonations,
            'monthlyDonations' => $months,
            'pendingTasks' => [
                ['label' => 'Volunteer applications awaiting review', 'count' => Volunteer::query()->where('status', 'pending')->count(), 'url' => route('admin.volunteers.index', ['status' => 'pending'])],
                ['label' => 'New partnership enquiries', 'count' => PartnershipEnquiry::query()->where('status', 'new')->count(), 'url' => route('admin.partnerships.index', ['status' => 'new'])],
                ['label' => 'New contact messages', 'count' => ContactMessage::query()->where('status', 'new')->count(), 'url' => route('admin.messages.index', ['status' => 'new'])],
                ['label' => 'Pending donations to reconcile', 'count' => Donation::query()->where('status', 'pending')->count(), 'url' => route('admin.donations.index', ['status' => 'pending'])],
                ['label' => 'Draft articles', 'count' => Article::query()->where('status', 'draft')->count(), 'url' => route('admin.articles.index', ['status' => 'draft'])],
            ],
            'topCampaigns' => Campaign::query()->orderByDesc('raised_amount')->limit(5)->get()
                ->map(fn ($campaign) => [
                    'title' => $campaign->t('title'),
                    'raised' => (float) $campaign->raised_amount,
                    'goal' => (float) $campaign->goal_amount,
                    'progress' => $campaign->progressPercent(),
                ]),
        ]);
    }
}
