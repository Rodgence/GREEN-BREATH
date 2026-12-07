<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Support\Presenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PublicationController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['q', 'type']);

        $publications = Publication::query()->where('is_public', true)
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->orderByDesc('published_at')->paginate(10)->withQueryString()
            ->through(fn ($publication) => Presenter::publication($publication));

        return Inertia::render('public/publications/index', [
            'publications' => $publications,
            'filters' => $filters,
            'types' => [
                'annual_report' => 'Annual reports',
                'research' => 'Research papers',
                'policy' => 'Policy briefs',
                'newsletter' => 'Newsletters',
                'other' => 'Other publications',
            ],
            'meta' => [
                'title' => 'Publications & Reports',
                'description' => 'Download GREEN BREATH annual reports, research papers, policy briefs and organisational publications.',
            ],
        ]);
    }

    public function download(Publication $publication)
    {
        abort_unless($publication->is_public, 404);
        abort_unless($publication->file_path && Storage::disk('public')->exists($publication->file_path), 404);

        $publication->increment('downloads');

        return Storage::disk('public')->download($publication->file_path, $publication->slug.'.'.pathinfo($publication->file_path, PATHINFO_EXTENSION));
    }
}
