<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Support\Presenter;
use Inertia\Inertia;
use Inertia\Response;

class ProgrammeController extends Controller
{
    public function index(): Response
    {
        $programmes = Programme::query()->published()
            ->withCount(['projects' => fn ($query) => $query->publiclyVisible()])
            ->orderByDesc('is_featured')->orderBy('sort_order')->get()
            ->map(fn ($programme) => Presenter::programme($programme));

        return Inertia::render('public/programmes/index', [
            'programmes' => $programmes,
            'meta' => [
                'title' => 'Environmental Programmes',
                'description' => 'Explore the six environmental programme areas through which GREEN BREATH restores land and renews livelihoods in Tanzania.',
            ],
        ]);
    }

    public function show(Programme $programme): Response
    {
        abort_unless($programme->status === 'published', 404);

        $programme->load([
            'projects' => fn ($query) => $query->publiclyVisible()->with('programme')->latest('start_date')->limit(6),
            'impactIndicators',
        ]);

        return Inertia::render('public/programmes/show', [
            'programme' => Presenter::programme($programme),
            'projects' => $programme->projects->map(fn ($project) => Presenter::project($project)),
            'indicators' => $programme->impactIndicators->map(fn ($indicator) => [
                'name' => $indicator->t('name'),
                'unit' => $indicator->unit,
                'achieved' => (float) $indicator->achieved_value,
                'target' => $indicator->target_value ? (float) $indicator->target_value : null,
                'verified' => $indicator->is_verified,
            ]),
            'meta' => [
                'title' => $programme->t('title'),
                'description' => $programme->t('tagline') ?: $programme->t('description'),
                'image' => Presenter::image($programme->image),
            ],
        ]);
    }
}
