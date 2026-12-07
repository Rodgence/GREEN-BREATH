<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Services\PagePresenter;
use App\Support\SectionRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Page::class);

        $pages = Page::query()->withCount('sections')->orderByDesc('is_home')->orderBy('sort_order')->get();

        return Inertia::render('admin/pages/index', [
            'pages' => $pages->map(fn ($page) => [
                'id' => $page->id,
                'title' => $page->t('title'),
                'slug' => $page->slug,
                'status' => $page->status,
                'is_home' => (bool) $page->is_home,
                'sections_count' => $page->sections_count,
                'updated_at' => $page->updated_at?->format('d M Y H:i'),
                'edit_url' => route('admin.pages.edit', $page),
                'view_url' => $page->url(),
                'delete_url' => $page->is_home ? null : route('admin.pages.destroy', $page),
            ]),
            'createUrl' => route('admin.pages.create'),
            'canCreate' => auth()->user()->can('pages.create'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Page::class);

        return Inertia::render('admin/pages/form', [
            'page' => null,
            'fields' => $this->fields(),
            'action' => route('admin.pages.store'),
            'method' => 'post',
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Page::class);

        $validated = $request->validate($this->rules());
        $page = Page::create($this->prepare($validated));
        $this->ensureSingleHome($page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page created. Add sections to build the page.');
    }

    public function edit(Page $page): Response
    {
        $this->authorize('update', $page);

        $sectionTypes = collect(SectionRegistry::definitionsForAdmin())->map(function ($definition) {
            $definition['fields'] = collect($definition['fields'])->map(function ($field) {
                if ($field['type'] === 'select' && ($field['options'] ?? []) === []) {
                    $field['options'] = $field['key'] === 'campaign_id'
                        ? Campaign::query()->orderBy('slug')->get()->mapWithKeys(fn ($campaign) => [$campaign->id => $campaign->t('title')])->all()
                        : GalleryAlbum::query()->orderBy('sort_order')->get()->mapWithKeys(fn ($album) => [$album->id => $album->t('title')])->all();
                }

                return $field;
            })->values()->all();

            return $definition;
        })->values()->all();

        return Inertia::render('admin/pages/builder', [
            'page' => [
                ...$page->toArray(),
                'display_title' => $page->t('title'),
                'view_url' => $page->url(),
                'preview_url' => route('admin.pages.preview', $page),
                'update_url' => route('admin.pages.update', $page),
                'sections_url' => route('admin.pages.sections.store', $page),
                'publish_url' => route('admin.pages.publish', $page),
                'duplicate_url' => route('admin.pages.duplicate', $page),
            ],
            'sections' => $page->sections->map(fn ($section) => [
                'id' => $section->id,
                'type' => $section->type,
                'label' => SectionRegistry::label($section->type),
                'name' => $section->name,
                'content' => $section->content ?? [],
                'settings' => $section->settings ?? [],
                'sort_order' => $section->sort_order,
                'is_visible' => (bool) $section->is_visible,
                'update_url' => route('admin.pages.sections.update', [$page, $section]),
                'delete_url' => route('admin.pages.sections.destroy', [$page, $section]),
                'duplicate_url' => route('admin.pages.sections.duplicate', [$page, $section]),
                'toggle_url' => route('admin.pages.sections.toggle', [$page, $section]),
            ]),
            'sectionTypes' => $sectionTypes,
            'reorderUrl' => route('admin.pages.sections.reorder', $page),
            'fields' => $this->fields(),
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $this->authorize('update', $page);

        $validated = $request->validate($this->rules($page));
        $page->update($this->prepare($validated, $page));
        $this->ensureSingleHome($page);

        return back()->with('success', 'Page settings saved.');
    }

    public function destroy(Page $page)
    {
        $this->authorize('delete', $page);
        abort_if($page->is_home, 403);

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    public function publish(Page $page)
    {
        $this->authorize('publish', $page);

        $parsing = $page->status === 'published';

        $page->update([
            'status' => $parsing ? 'draft' : 'published',
            'published_at' => $parsing ? null : now(),
        ]);

        return back()->with('success', $parsing ? 'Page unpublished.' : 'Page published.');
    }

    public function duplicate(Page $page)
    {
        $this->authorize('create', Page::class);

        $copy = $page->replicate();
        $copy->slug = $page->slug.'-copy-'.Str::lower(Str::random(4));
        $copy->is_home = false;
        $copy->status = 'draft';
        $copy->published_at = null;
        $copy->title = [...$page->title, 'en' => $page->t('title', 'en').' (copy)'];
        $copy->save();

        foreach ($page->sections as $section) {
            $clone = $section->replicate();
            $clone->page_id = $copy->id;
            $clone->save();
        }

        return redirect()->route('admin.pages.edit', $copy)->with('success', 'Page duplicated.');
    }

    public function preview(Page $page, PagePresenter $presenter): Response
    {
        $this->authorize('view', $page);
        $page->load('visibleSections');

        return Inertia::render('public/page', [
            'page' => $presenter->present($page),
            'preview' => true,
        ]);
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Page title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'translatable' => true],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'body', 'label' => 'Body (used when no sections are added)', 'type' => 'richtext', 'translatable' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']],
            ['name' => 'published_at', 'label' => 'Publish date & time', 'type' => 'datetime'],
            ['name' => 'is_home', 'label' => 'Use as homepage', 'type' => 'checkbox'],
            ['name' => 'og_image', 'label' => 'Social share image', 'type' => 'media'],
            ['name' => 'meta_title', 'label' => 'SEO title', 'type' => 'text', 'translatable' => true],
            ['name' => 'meta_description', 'label' => 'SEO description', 'type' => 'textarea', 'translatable' => true],
        ];
    }

    protected function rules(?Page $page = null): array
    {
        return [
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.sw' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:pages,slug'.($page ? ','.$page->id : '')],
            'subtitle' => ['nullable', 'array'],
            'subtitle.en' => ['nullable', 'string', 'max:255'],
            'subtitle.sw' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'array'],
            'excerpt.en' => ['nullable', 'string'],
            'excerpt.sw' => ['nullable', 'string'],
            'body' => ['nullable', 'array'],
            'body.en' => ['nullable', 'string'],
            'body.sw' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'is_home' => ['boolean'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'array'],
            'meta_title.en' => ['nullable', 'string', 'max:255'],
            'meta_title.sw' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array'],
            'meta_description.en' => ['nullable', 'string', 'max:500'],
            'meta_description.sw' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function prepare(array $validated, ?Page $page = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? 'page');

        $validated['is_home'] ??= false;
        $validated['created_by'] ??= auth()->id();

        if ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        } elseif (blank($validated['published_at'] ?? null)) {
            $validated['published_at'] = now();
        }

        return $validated;
    }

    protected function ensureSingleHome(Page $page): void
    {
        if ($page->is_home) {
            Page::query()->whereKeyNot($page->id)->where('is_home', true)->update(['is_home' => false]);
        }
    }
}
