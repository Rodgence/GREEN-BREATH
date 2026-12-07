<?php

namespace App\Http\Controllers\Admin;

use App\Models\Programme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProgrammeController extends ResourceController
{
    protected array $searchable = ['slug', 'title'];

    protected array $withCount = ['projects'];

    protected array $defaultOrder = ['sort_order', 'asc'];

    protected function modelClass(): string
    {
        return Programme::class;
    }

    protected function module(): string
    {
        return 'programmes';
    }

    protected function resourceTitle(): string
    {
        return 'Programme';
    }

    protected function description(): string
    {
        return 'Manage the environmental programme areas presented on the public website.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'translated' => true],
            ['key' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['key' => 'projects_count', 'label' => 'Projects', 'type' => 'number'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Programme title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'help' => 'Leave blank to generate from the English title.'],
            ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'translatable' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'richtext', 'translatable' => true],
            ['name' => 'objectives', 'label' => 'Objectives (one per line)', 'type' => 'lines', 'translatable' => true],
            ['name' => 'activities', 'label' => 'Activities (one per line)', 'type' => 'lines', 'translatable' => true],
            ['name' => 'outcomes', 'label' => 'Expected outcomes (one per line)', 'type' => 'lines', 'translatable' => true],
            ['name' => 'icon', 'label' => 'Icon key', 'type' => 'text', 'help' => 'A lucide icon name such as Leaf, TreePine, Sun, Recycle, GraduationCap, HeartPulse, TrendingUp.'],
            ['name' => 'image', 'label' => 'Featured image', 'type' => 'media'],
            ['name' => 'color', 'label' => 'Accent colour', 'type' => 'text', 'help' => 'Hex colour, e.g. #2F9E44'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'is_featured', 'label' => 'Feature on homepage', 'type' => 'checkbox'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']],
            ['name' => 'meta_title', 'label' => 'SEO title', 'type' => 'text', 'translatable' => true],
            ['name' => 'meta_description', 'label' => 'SEO description', 'type' => 'textarea', 'translatable' => true],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:programmes,slug'.($record ? ','.$record->id : '')],
            ...$this->translatedRule('tagline'),
            ...$this->translatedRule('description'),
            ...$this->linesRules('objectives'),
            ...$this->linesRules('activities'),
            ...$this->linesRules('outcomes'),
            'icon' => ['nullable', 'string', 'max:60'],
            'image' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['boolean'],
            'status' => ['required', 'in:draft,published,archived'],
            ...$this->translatedRule('meta_title'),
            ...$this->translatedRule('meta_description'),
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? 'programme');

        $validated['sort_order'] ??= 0;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'slug' => $record->slug,
            'projects_count' => $record->projects_count ?? 0,
            'status' => $record->status,
            'is_featured' => (bool) $record->is_featured,
            'sort_order' => $record->sort_order,
            'edit_url' => route('admin.programmes.edit', $record),
            'delete_url' => route('admin.programmes.destroy', $record),
            'view_url' => route('programmes.show', $record->slug),
        ];
    }

    protected function canDelete(Model $record): bool
    {
        return $record->projects()->count() === 0;
    }
}
