<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CampaignController extends ResourceController
{
    protected array $searchable = ['slug', 'title'];

    protected array $with = ['project'];

    protected function modelClass(): string
    {
        return Campaign::class;
    }

    protected function module(): string
    {
        return 'campaigns';
    }

    protected function resourceTitle(): string
    {
        return 'Campaign';
    }

    protected function description(): string
    {
        return 'Manage fundraising campaigns, goals and donation amount presets.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Campaign', 'type' => 'text'],
            ['key' => 'goal', 'label' => 'Goal', 'type' => 'currency'],
            ['key' => 'raised', 'label' => 'Raised', 'type' => 'currency'],
            ['key' => 'progress', 'label' => 'Progress', 'type' => 'progress'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Campaign title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'richtext', 'translatable' => true],
            ['name' => 'image', 'label' => 'Featured image', 'type' => 'media'],
            ['name' => 'goal_amount', 'label' => 'Funding goal', 'type' => 'decimal', 'required' => true],
            ['name' => 'currency', 'label' => 'Currency', 'type' => 'select', 'options' => ['TZS' => 'TZS', 'USD' => 'USD', 'EUR' => 'EUR']],
            ['name' => 'project_id', 'label' => 'Linked project', 'type' => 'select', 'options' => $this->projectOptions(), 'placeholder' => 'No specific project'],
            ['name' => 'presets', 'label' => 'Donation presets (comma separated)', 'type' => 'tags'],
            ['name' => 'starts_at', 'label' => 'Start date', 'type' => 'date'],
            ['name' => 'ends_at', 'label' => 'End date', 'type' => 'date'],
            ['name' => 'is_active', 'label' => 'Accept donations', 'type' => 'checkbox'],
            ['name' => 'is_featured', 'label' => 'Feature on homepage', 'type' => 'checkbox'],
            ['name' => 'meta_title', 'label' => 'SEO title', 'type' => 'text', 'translatable' => true],
            ['name' => 'meta_description', 'label' => 'SEO description', 'type' => 'textarea', 'translatable' => true],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:campaigns,slug'.($record ? ','.$record->id : '')],
            ...$this->translatedRule('summary'),
            ...$this->translatedRule('description'),
            'image' => ['nullable', 'string', 'max:500'],
            'goal_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'in:TZS,USD,EUR'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'presets' => ['nullable', 'array'],
            'presets.*' => ['numeric', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            ...$this->translatedRule('meta_title'),
            ...$this->translatedRule('meta_description'),
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? 'campaign');

        $validated['presets'] = collect($validated['presets'] ?? [])
            ->map(fn ($value) => (int) $value)->filter()->values()->all() ?: null;

        $validated['is_active'] ??= false;
        $validated['is_featured'] ??= false;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'goal' => number_format((float) $record->goal_amount).' '.$record->currency,
            'raised' => number_format((float) $record->raised_amount).' '.$record->currency,
            'progress' => $record->progressPercent(),
            'is_active' => (bool) $record->is_active,
            'is_featured' => (bool) $record->is_featured,
            'edit_url' => route('admin.campaigns.edit', $record),
            'delete_url' => route('admin.campaigns.destroy', $record),
            'view_url' => route('donate.campaign', $record->slug),
        ];
    }

    protected function canDelete(Model $record): bool
    {
        return $record->donations()->where('status', 'confirmed')->count() === 0;
    }

    protected function projectOptions(): array
    {
        return Project::query()->orderBy('code')->get()
            ->mapWithKeys(fn ($project) => [$project->id => $project->code.' - '.$project->t('title')])
            ->all();
    }
}
