<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\ImpactIndicator;
use App\Models\PartnershipEnquiry;
use App\Models\Project;
use App\Models\Volunteer;
use App\Models\VolunteerAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ReportController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $this->authorize('viewAny', Donation::class);

        [$from, $to] = $this->range($request);

        $confirmed = Donation::query()->confirmed()->whereBetween('confirmed_at', [$from, $to]);

        $monthly = collect(range(0, 11))->map(function ($offset) use ($from) {
            $date = $from->copy()->addMonths($offset);
            if ($date->greaterThan(now())) {
                return null;
            }

            return [
                'label' => $date->format('M Y'),
                'total' => (float) Donation::query()->confirmed()
                    ->whereYear('confirmed_at', $date->year)
                    ->whereMonth('confirmed_at', $date->month)
                    ->sum('amount'),
                'count' => Donation::query()->confirmed()
                    ->whereYear('confirmed_at', $date->year)
                    ->whereMonth('confirmed_at', $date->month)
                    ->count(),
            ];
        })->filter()->values();

        return Inertia::render('admin/reports/index', [
            'range' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'financial' => [
                'confirmed_total' => (float) (clone $confirmed)->sum('amount'),
                'confirmed_count' => (clone $confirmed)->count(),
                'average' => (float) (clone $confirmed)->avg('amount'),
                'pending_total' => (float) Donation::query()->where('status', 'pending')->whereBetween('created_at', [$from, $to])->sum('amount'),
                'refunded_total' => (float) Donation::query()->where('status', 'refunded')->whereBetween('created_at', [$from, $to])->sum('amount'),
                'donors' => Donor::query()->whereBetween('created_at', [$from, $to])->count(),
            ],
            'statusBreakdown' => Donation::query()->whereBetween('created_at', [$from, $to])
                ->selectRaw('status, count(*) as total, sum(amount) as amount')
                ->groupBy('status')->get(),
            'providerBreakdown' => Donation::query()->confirmed()->whereBetween('confirmed_at', [$from, $to])
                ->selectRaw('provider, count(*) as total, sum(amount) as amount')
                ->groupBy('provider')->get(),
            'campaignBreakdown' => Campaign::query()->withCount(['confirmedDonations as donations_count'])
                ->withSum(['confirmedDonations as donations_total' => fn ($q) => $q->whereBetween('confirmed_at', [$from, $to])], 'amount')
                ->orderByDesc('donations_total')->limit(10)->get()
                ->map(fn ($campaign) => [
                    'title' => $campaign->t('title'),
                    'goal' => (float) $campaign->goal_amount,
                    'raised' => (float) $campaign->raised_amount,
                    'progress' => $campaign->progressPercent(),
                    'donations_count' => $campaign->donations_count,
                    'donations_total' => (float) ($campaign->donations_total ?? 0),
                ]),
            'monthly' => $monthly,
            'projects' => Project::query()->selectRaw('status, count(*) as total')->groupBy('status')->get(),
            'volunteers' => Volunteer::query()->selectRaw('status, count(*) as total')->groupBy('status')->get(),
            'partnerships' => PartnershipEnquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->get(),
            'impact' => [
                'verified' => ImpactIndicator::query()->where('is_verified', true)->count(),
                'unverified' => ImpactIndicator::query()->where('is_verified', false)->count(),
            ],
            'content' => [
                'articles_published' => Article::query()->published()->count(),
                'articles_draft' => Article::query()->where('status', 'draft')->count(),
                'contact_messages_new' => ContactMessage::query()->where('status', 'new')->count(),
                'volunteer_assignments' => VolunteerAssignment::query()->count(),
            ],
            'exports' => [
                'donations' => route('admin.reports.donations', ['from' => $from->toDateString(), 'to' => $to->toDateString()]),
                'projects' => route('admin.reports.projects'),
                'volunteers' => route('admin.reports.volunteers'),
                'partnerships' => route('admin.reports.partnerships'),
            ],
        ]);
    }

    public function donations(Request $request)
    {
        $this->authorize('export', Donation::class);
        [$from, $to] = $this->range($request);

        return Response::streamDownload(function () use ($from, $to) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Reference', 'Confirmed at', 'Donor', 'Amount', 'Currency', 'Frequency', 'Provider', 'Campaign', 'Receipt']);

            Donation::query()->confirmed()->with('campaign')
                ->whereBetween('confirmed_at', [$from, $to])->chunk(500, function ($donations) use ($handle) {
                    foreach ($donations as $donation) {
                        fputcsv($handle, [
                            $donation->reference,
                            $donation->confirmed_at?->toDateTimeString(),
                            $donation->displayDonorName(),
                            $donation->amount,
                            $donation->currency,
                            $donation->frequency,
                            $donation->provider,
                            $donation->campaign?->t('title'),
                            $donation->receipt_number,
                        ]);
                    }
                });

            fclose($handle);
        }, 'greenbreath-financial-report-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function projects()
    {
        $this->authorize('export', Project::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Code', 'Project', 'Programme', 'Location', 'Status', 'Start', 'End', 'Beneficiaries', 'Budget', 'Currency']);

            Project::query()->with('programme')->chunk(500, function ($projects) use ($handle) {
                foreach ($projects as $project) {
                    fputcsv($handle, [
                        $project->code,
                        $project->t('title'),
                        $project->programme?->t('title'),
                        $project->location,
                        $project->status,
                        $project->start_date?->toDateString(),
                        $project->end_date?->toDateString(),
                        $project->beneficiaries,
                        $project->budget,
                        $project->currency,
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-projects.csv', ['Content-Type' => 'text/csv']);
    }

    public function volunteers()
    {
        $this->authorize('export', Volunteer::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Location', 'Status', 'Applied']);

            Volunteer::query()->chunk(500, function ($volunteers) use ($handle) {
                foreach ($volunteers as $volunteer) {
                    fputcsv($handle, [
                        $volunteer->fullName(),
                        $volunteer->email,
                        $volunteer->phone,
                        $volunteer->location,
                        $volunteer->status,
                        $volunteer->created_at?->toDateString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-volunteers.csv', ['Content-Type' => 'text/csv']);
    }

    public function partnerships()
    {
        $this->authorize('export', PartnershipEnquiry::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Organisation', 'Contact', 'Email', 'Type', 'Status', 'Received']);

            PartnershipEnquiry::query()->chunk(500, function ($enquiries) use ($handle) {
                foreach ($enquiries as $enquiry) {
                    fputcsv($handle, [
                        $enquiry->organisation_name,
                        $enquiry->contact_name,
                        $enquiry->email,
                        $enquiry->type,
                        $enquiry->status,
                        $enquiry->created_at?->toDateString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-partnerships.csv', ['Content-Type' => 'text/csv']);
    }

    protected function range(Request $request): array
    {
        $from = $request->query('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : now()->startOfYear();

        $to = $request->query('to')
            ? Carbon::parse($request->query('to'))->endOfDay()
            : now()->endOfDay();

        return [$from, $to];
    }
}
