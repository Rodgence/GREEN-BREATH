<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Campaign;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Partner;
use App\Models\Programme;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Support\Presenter;
use App\Support\SectionRegistry;

class PagePresenter
{
    public function present(Page $page): array
    {
        return [
            'id' => $page->id,
            'slug' => $page->slug,
            'title' => $page->t('title'),
            'subtitle' => $page->t('subtitle'),
            'excerpt' => $page->t('excerpt'),
            'body' => $page->t('body'),
            'is_home' => $page->is_home,
            'meta_title' => $page->t('meta_title') ?: $page->t('title'),
            'meta_description' => $page->t('meta_description') ?: $page->t('excerpt'),
            'og_image' => Presenter::image($page->og_image),
            'status' => $page->status,
            'updated_at' => $page->updated_at?->toIso8601String(),
            'sections' => $page->visibleSections->map(fn ($section) => [
                'id' => $section->id,
                'type' => $section->type,
                'name' => $section->name,
                'content' => $this->content($section),
                'settings' => $section->settings ?? [],
                'data' => $this->data($section->type, $section->content ?? []),
            ])->values()->all(),
        ];
    }

    protected function content(PageSection $section): array
    {
        $content = $section->content ?? [];

        foreach (SectionRegistry::fields($section->type) as $field) {
            $key = $field['key'] ?? null;

            if (($field['type'] ?? null) === 'media' && $key && filled($content[$key] ?? null) && is_string($content[$key])) {
                $content[$key] = Presenter::image($content[$key]);
            }
        }

        return $content;
    }

    protected function data(string $type, array $content): array
    {
        return match ($type) {
            'programme_cards' => [
                'programmes' => Programme::query()->published()
                    ->orderByDesc('is_featured')->orderBy('sort_order')
                    ->limit((int) ($content['limit'] ?? 6))->get()
                    ->map(fn ($programme) => Presenter::programme($programme))->all(),
            ],
            'project_cards' => [
                'projects' => Project::query()->publiclyVisible()
                    ->with('programme')->orderByDesc('is_featured')->latest('start_date')
                    ->limit((int) ($content['limit'] ?? 3))->get()
                    ->map(fn ($project) => Presenter::project($project))->all(),
            ],
            'donation_appeal' => [
                'campaign' => ($campaign = filled($content['campaign_id'] ?? null)
                    ? Campaign::query()->find($content['campaign_id'])
                    : Campaign::query()->where('is_featured', true)->first())
                    ? Presenter::campaign($campaign) : null,
            ],
            'team' => [
                'team' => TeamMember::query()->where('is_active', true)->orderBy('sort_order')
                    ->limit((int) ($content['limit'] ?? 8))->get()
                    ->map(fn ($member) => Presenter::teamMember($member))->all(),
            ],
            'partners' => [
                'partners' => Partner::query()->where('is_public', true)->orderBy('sort_order')->get()
                    ->map(fn ($partner) => Presenter::partner($partner))->all(),
            ],
            'gallery' => [
                'album' => ($album = filled($content['album_id'] ?? null)
                    ? GalleryAlbum::query()->with('media')->find($content['album_id'])
                    : GalleryAlbum::query()->with('media')->where('status', 'published')->first())
                    ? [
                        'title' => $album->t('title'),
                        'slug' => $album->slug,
                        'images' => $album->media->take((int) ($content['limit'] ?? 8))
                            ->map(fn ($media) => Presenter::media($media))->all(),
                    ] : null,
            ],
            'downloads' => [
                'publications' => Publication::query()->where('is_public', true)
                    ->orderByDesc('published_at')->limit((int) ($content['limit'] ?? 4))->get()
                    ->map(fn ($publication) => Presenter::publication($publication))->all(),
            ],
            'latest_news' => [
                'articles' => Article::query()->published()->with(['category', 'author'])
                    ->latest('published_at')->limit((int) ($content['limit'] ?? 3))->get()
                    ->map(fn ($article) => Presenter::article($article))->all(),
            ],
            default => [],
        };
    }
}
