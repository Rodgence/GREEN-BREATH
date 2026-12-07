<?php

namespace App\Http\Controllers\Admin;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Model;

class TeamController extends ResourceController
{
    protected array $searchable = ['name', 'email'];

    protected array $defaultOrder = ['sort_order', 'asc'];

    protected function modelClass(): string
    {
        return TeamMember::class;
    }

    protected function module(): string
    {
        return 'team';
    }

    protected function resourceTitle(): string
    {
        return 'Team member';
    }

    protected function description(): string
    {
        return 'Manage leadership, staff and volunteer profiles displayed on the website.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['key' => 'role', 'label' => 'Role', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'required' => true],
            ['name' => 'role', 'label' => 'Position / role', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'bio', 'label' => 'Short biography', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'media'],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'is_active', 'label' => 'Show on website', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            ...$this->translatedRule('role', true),
            ...$this->translatedRule('bio'),
            'photo' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['sort_order'] ??= 0;
        $validated['is_active'] ??= false;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'role' => $record->t('role'),
            'email' => $record->email,
            'sort_order' => $record->sort_order,
            'is_active' => (bool) $record->is_active,
            'edit_url' => route('admin.team.edit', $record),
            'delete_url' => route('admin.team.destroy', $record),
        ];
    }
}
