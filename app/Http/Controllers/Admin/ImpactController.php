<?php

namespace App\Http\Controllers\Admin;

use App\Models\ImpactIndicator;
use App\Models\Programme;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;

class ImpactController extends ResourceController
{
    protected array $searchable = ['name', 'unit'];

    protected array $with = ['project', 'programme'];

    protected function modelClass(): string
    {
        return ImpactIndicator::class;
    }

    protected function module(): string
    {
        return 'impact';
    }

    protected function resourceTitle(): string
    {
        return 'Impact indicator';
    }

    protected function description(): string
    {
        return 'Manage verified environmental and social impact indicators across projects and programmes.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Indicator', 'type' => 'text'],
            ['key' => 'project', 'label' => 'Project', 'type' => 'text'],
            ['key' => 'achieved', 'label' => 'Achieved', 'type' => 'text'],
            ['key' => 'target', 'label' => 'Target', 'type' => 'text'],
            ['key' => 'is_verified', 'label' => 'Verified', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Indicator name', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'project_id', 'label' => 'Project', 'type' => 'select', 'options' => Project::query()->orderBy('code')->get()->mapWithKeys(fn ($project) => [$project->id => $project->code.' - '.$project->t('title')])->all()],
            ['name' => 'programme_id', 'label' => 'Programme', 'type' => 'select', 'options' => Programme::query()->orderBy('sort_order')->get()->mapWithKeys(fn ($programme) => [$programme->id => $programme->t('title')])->all()],
            ['name' => 'unit', 'label' => 'Unit of measure', 'type' => 'text', 'help' => 'e.g. hectares, trees, households'],
            ['name' => 'target_value', 'label' => 'Target value', 'type' => 'decimal'],
            ['name' => 'achieved_value', 'label' => 'Achieved value', 'type' => 'decimal'],
            ['name' => 'notes', 'label' => 'Verification notes', 'type' => 'textarea', 'translatable' => true],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('name', true),
            'project_id' => ['nullable', 'exists:projects,id'],
            'programme_id' => ['nullable', 'exists:programmes,id'],
            'unit' => ['nullable', 'string', 'max:40'],
            'target_value' => ['nullable', 'numeric', 'min:0'],
            'achieved_value' => ['nullable', 'numeric', 'min:0'],
            ...$this->translatedRule('notes'),
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['achieved_value'] ??= 0;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->t('name'),
            'project' => $record->project?->t('title'),
            'achieved' => number_format((float) $record->achieved_value).' '.$record->unit,
            'target' => $record->target_value ? number_format((float) $record->target_value).' '.$record->unit : '-',
            'is_verified' => (bool) $record->is_verified,
            'edit_url' => route('admin.impact.edit', $record),
            'delete_url' => route('admin.impact.destroy', $record),
        ];
    }

    public function verify(ImpactIndicator $indicator)
    {
        $this->authorize('approve', $indicator);

        $indicator->update([
            'is_verified' => ! $indicator->is_verified,
            'verified_at' => $indicator->is_verified ? null : now(),
            'verified_by' => $indicator->is_verified ? null : auth()->id(),
        ]);

        return back()->with('success', 'Impact indicator verification updated.');
    }
}
