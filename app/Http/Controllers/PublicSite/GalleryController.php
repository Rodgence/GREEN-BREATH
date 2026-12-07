<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Support\Presenter;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        $albums = GalleryAlbum::query()->where('status', 'published')
            ->withCount('media')->with('cover')
            ->orderBy('sort_order')->latest('published_at')->get()
            ->map(fn ($album) => Presenter::album($album));

        return Inertia::render('public/gallery/index', [
            'albums' => $albums,
            'meta' => [
                'title' => 'Media Gallery',
                'description' => 'Photo and video highlights from GREEN BREATH restoration sites and community programmes.',
            ],
        ]);
    }

    public function show(GalleryAlbum $album): Response
    {
        abort_unless($album->status === 'published', 404);

        $album->load(['media', 'cover']);

        return Inertia::render('public/gallery/show', [
            'album' => Presenter::album($album),
            'images' => $album->media->map(fn ($media) => Presenter::media($media)),
            'meta' => [
                'title' => $album->t('title'),
                'description' => $album->t('description'),
                'image' => $album->cover ? Presenter::image($album->cover->path) : null,
            ],
        ]);
    }
}
