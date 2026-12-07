<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArticleController extends ResourceController
{
    protected array $searchable = ['slug', 'title'];

    protected array $with = ['category', 'author'];

    protected function modelClass(): string
    {
        return Article::class;
    }

    protected function module(): string
    {
        return 'articles';
    }

    protected function resourceTitle(): string
    {
        return 'Article';
    }

    protected function description(): string
    {
        return 'Publish environmental news, project updates, press releases and organisational announcements.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
            ['key' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'published_at', 'label' => 'Published', 'type' => 'text'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['key' => 'views', 'label' => 'Views', 'type' => 'number'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'options' => $this->categoryOptions()],
            ['name' => 'author_id', 'label' => 'Author', 'type' => 'select', 'options' => $this->authorOptions()],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'body', 'label' => 'Article body', 'type' => 'richtext', 'translatable' => true],
            ['name' => 'image', 'label' => 'Featured image', 'type' => 'media'],
            ['name' => 'video_url', 'label' => 'Video URL', 'type' => 'text'],
            ['name' => 'tags', 'label' => 'Tags (comma separated)', 'type' => 'tags'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'scheduled' => 'Scheduled', 'published' => 'Published', 'archived' => 'Archived']],
            ['name' => 'published_at', 'label' => 'Publish date & time', 'type' => 'datetime'],
            ['name' => 'is_featured', 'label' => 'Featured article', 'type' => 'checkbox'],
            ['name' => 'meta_title', 'label' => 'SEO title', 'type' => 'text', 'translatable' => true],
            ['name' => 'meta_description', 'label' => 'SEO description', 'type' => 'textarea', 'translatable' => true],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:articles,slug'.($record ? ','.$record->id : '')],
            'category_id' => ['nullable', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:users,id'],
            ...$this->translatedRule('excerpt'),
            ...$this->translatedRule('body'),
            'image' => ['nullable', 'string', 'max:500'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:60'],
            'status' => ['required', 'in:draft,scheduled,published,archived'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            ...$this->translatedRule('meta_title'),
            ...$this->translatedRule('meta_description'),
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? 'article');

        $validated['author_id'] ??= auth()->id();
        $validated['is_featured'] ??= false;
        $validated['tags'] = array_values($validated['tags'] ?? []);

        if ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        } elseif (blank($validated['published_at'] ?? null)) {
            $validated['published_at'] = now();
        }

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'category' => $record->category?->t('name'),
            'status' => $record->status,
            'published_at' => $record->published_at?->format('d M Y H:i'),
            'is_featured' => (bool) $record->is_featured,
            'views' => $record->views,
            'edit_url' => route('admin.articles.edit', $record),
            'delete_url' => route('admin.articles.destroy', $record),
            'view_url' => route('news.show', $record->slug),
        ];
    }

    protected function categoryOptions(): array
    {
        return Category::query()->orderBy('slug')->get()
            ->mapWithKeys(fn ($category) => [$category->id => $category->t('name')])->all();
    }

    protected function authorOptions(): array
    {
        return User::query()->orderBy('name')->get()
            ->mapWithKeys(fn ($user) => [$user->id => $user->name])->all();
    }
}
