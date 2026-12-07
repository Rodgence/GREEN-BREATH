<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PartnerController extends ResourceController
{
    protected array $searchable = ['name', 'slug', 'category'];

    protected array $defaultOrder = ['sort_order', 'asc'];

    protected function modelClass(): string
    {
        return Partner::class;
    }

    protected function module(): string
    {
        return 'partnerships';
    }

    protected function resourceTitle(): string
    {
        return 'Partner';
    }

    protected function description(): string
    {
        return 'Manage the public partner and sponsor directory.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Partner', 'type' => 'text'],
            ['key' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['key' => 'is_public', 'label' => 'Public', 'type' => 'boolean'],
            ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Partner name', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'logo', 'label' => 'Logo', 'type' => 'media'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'website', 'label' => 'Website URL', 'type' => 'text'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'help' => 'e.g. Government, Development partner, Corporate, Community'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'is_public', 'label' => 'Show in public directory', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:partners,slug'.($record ? ','.$record->id : '')],
            'logo' => ['nullable', 'string', 'max:500'],
            ...$this->translatedRule('description'),
            'website' => ['nullable', 'url', 'max:255'],
            'category' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_public' => ['boolean'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['sort_order'] ??= 0;
        $validated['is_public'] ??= false;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'category' => $record->category,
            'is_public' => (bool) $record->is_public,
            'sort_order' => $record->sort_order,
            'edit_url' => route('admin.partnerships.partners.edit', $record),
            'delete_url' => route('admin.partnerships.partners.destroy', $record),
        ];
    }

    protected function routeName(string $action): string
    {
        return 'admin.partnerships.partners.'.$action;
    }
}
