<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Models\Project;
use App\Support\Presenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['q', 'programme', 'status', 'location']);

        $projects = Project::query()->publiclyVisible()
            ->with('programme')
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($filters['programme'] ?? null, fn ($query, $slug) => $query->whereHas('programme', fn ($q) => $q->where('slug', $slug)))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['location'] ?? null, fn ($query, $location) => $query->where('location', 'like', "%{$location}%"))
            ->orderByDesc('is_featured')
            ->latest('start_date')
            ->paginate(9)
            ->withQueryString()
            ->through(fn ($project) => Presenter::project($project));

        return Inertia::render('public/projects/index', [
            'projects' => $projects,
            'programmes' => Programme::query()->published()->orderBy('sort_order')->get()
                ->map(fn ($programme) => ['slug' => $programme->slug, 'title' => $programme->t('title')]),
            'filters' => $filters,
            'statuses' => Project::STATUSES,
            'meta' => [
                'title' => 'Environmental Projects',
                'description' => 'Browse GREEN BREATH project sites across Tanzania, including restoration of abandoned mines, quarries, riverbanks and dumpsites.',
            ],
        ]);
    }

    public function show(Project $project): Response
    {
        abort_if($project->status === 'archived', 404);

        $project->load([
            'programme',
            'manager',
            'milestones',
            'updates' => fn ($query) => $query->whereNotNull('published_at')->latest('published_at'),
            'impactIndicators',
            'campaigns' => fn ($query) => $query->where('is_active', true),
        ]);

        return Inertia::render('public/projects/show', [
            'project' => Presenter::project($project),
            'milestones' => $project->milestones->map(fn ($milestone) => [
                'title' => $milestone->t('title'),
                'description' => $milestone->t('description'),
                'due_date' => $milestone->due_date?->format('d M Y'),
                'completed' => $milestone->completed_at !== null,
                'status' => $milestone->status,
            ]),
            'updates' => $project->updates->map(fn ($update) => [
                'title' => $update->t('title'),
                'body' => $update->t('body'),
                'image' => Presenter::image($update->image),
                'published_at' => $update->published_at?->format('d M Y'),
            ]),
            'indicators' => $project->impactIndicators->map(fn ($indicator) => [
                'name' => $indicator->t('name'),
                'unit' => $indicator->unit,
                'achieved' => (float) $indicator->achieved_value,
                'target' => $indicator->target_value ? (float) $indicator->target_value : null,
                'verified' => $indicator->is_verified,
            ]),
            'campaigns' => $project->campaigns->map(fn ($campaign) => Presenter::campaign($campaign)),
            'meta' => [
                'title' => $project->t('title'),
                'description' => $project->t('summary'),
                'image' => Presenter::image($project->image),
            ],
        ]);
    }
}
