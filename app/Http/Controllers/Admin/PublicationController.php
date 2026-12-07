<?php

namespace App\Http\Controllers\Admin;

use App\Models\Publication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PublicationController extends ResourceController
{
    protected array $searchable = ['slug', 'title'];

    protected function modelClass(): string
    {
        return Publication::class;
    }

    protected function module(): string
    {
        return 'publications';
    }

    protected function resourceTitle(): string
    {
        return 'Publication';
    }

    protected function description(): string
    {
        return 'Manage annual reports, research papers, policy briefs and downloadable publications.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
            ['key' => 'type', 'label' => 'Type', 'type' => 'text'],
            ['key' => 'published_at', 'label' => 'Published', 'type' => 'text'],
            ['key' => 'downloads', 'label' => 'Downloads', 'type' => 'number'],
            ['key' => 'is_public', 'label' => 'Public', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'type', 'label' => 'Publication type', 'type' => 'select', 'options' => [
                'annual_report' => 'Annual report',
                'research' => 'Research paper',
                'policy' => 'Policy brief',
                'newsletter' => 'Newsletter',
                'other' => 'Other',
            ]],
            ['name' => 'file_path', 'label' => 'Document file', 'type' => 'file'],
            ['name' => 'cover_image', 'label' => 'Cover image', 'type' => 'media'],
            ['name' => 'published_at', 'label' => 'Publication date', 'type' => 'date'],
            ['name' => 'is_public', 'label' => 'Publicly downloadable', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:publications,slug'.($record ? ','.$record->id : '')],
            ...$this->translatedRule('description'),
            'type' => ['required', 'in:annual_report,research,policy,newsletter,other'],
            'file_path' => ['nullable', 'string', 'max:500'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'published_at' => ['nullable', 'date'],
            'is_public' => ['boolean'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? 'publication');

        $validated['is_public'] ??= false;
        $validated['published_at'] ??= now()->toDateString();

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'type' => ucfirst(str_replace('_', ' ', $record->type)),
            'published_at' => $record->published_at?->format('d M Y'),
            'downloads' => $record->downloads,
            'is_public' => (bool) $record->is_public,
            'edit_url' => route('admin.publications.edit', $record),
            'delete_url' => route('admin.publications.destroy', $record),
            'view_url' => route('publications.download', $record->slug),
        ];
    }
}
