<?php

namespace App\Http\Controllers\Admin;

use App\Models\ImpactIndicator;
use App\Models\Milestone;
use App\Models\Programme;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends ResourceController
{
    protected array $searchable = ['code', 'slug', 'title', 'location'];

    protected array $with = ['programme', 'manager'];

    protected array $withCount = ['milestones', 'impactIndicators'];

    protected function modelClass(): string
    {
        return Project::class;
    }

    protected function module(): string
    {
        return 'projects';
    }

    protected function resourceTitle(): string
    {
        return 'Project';
    }

    protected function description(): string
    {
        return 'Manage project sites, milestones, progress updates and verified impact indicators.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Project', 'type' => 'text'],
            ['key' => 'code', 'label' => 'Code', 'type' => 'text'],
            ['key' => 'programme', 'label' => 'Programme', 'type' => 'text'],
            ['key' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'beneficiaries', 'label' => 'Beneficiaries', 'type' => 'number'],
            ['key' => 'milestones_count', 'label' => 'Milestones', 'type' => 'number'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'code', 'label' => 'Project code', 'type' => 'text', 'required' => true],
            ['name' => 'title', 'label' => 'Project title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'programme_id', 'label' => 'Programme', 'type' => 'select', 'options' => $this->programmeOptions()],
            ['name' => 'manager_id', 'label' => 'Project manager', 'type' => 'select', 'options' => $this->managerOptions(), 'placeholder' => 'Unassigned'],
            ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'richtext', 'translatable' => true],
            ['name' => 'objectives', 'label' => 'Objectives (one per line)', 'type' => 'lines', 'translatable' => true],
            ['name' => 'location', 'label' => 'Project location', 'type' => 'text'],
            ['name' => 'district', 'label' => 'District', 'type' => 'text'],
            ['name' => 'region', 'label' => 'Region', 'type' => 'text'],
            ['name' => 'latitude', 'label' => 'Latitude', 'type' => 'decimal'],
            ['name' => 'longitude', 'label' => 'Longitude', 'type' => 'decimal'],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => collect(Project::STATUSES)->mapWithKeys(fn ($status) => [$status => ucfirst($status)])->all()],
            ['name' => 'beneficiaries', 'label' => 'Number of beneficiaries', 'type' => 'number'],
            ['name' => 'beneficiary_description', 'label' => 'Beneficiary description', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'budget', 'label' => 'Budget', 'type' => 'decimal'],
            ['name' => 'currency', 'label' => 'Currency', 'type' => 'select', 'options' => ['TZS' => 'TZS', 'USD' => 'USD', 'EUR' => 'EUR']],
            ['name' => 'funding_source', 'label' => 'Funding information', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'image', 'label' => 'Featured image', 'type' => 'media'],
            ['name' => 'gallery', 'label' => 'Project gallery', 'type' => 'media_list'],
            ['name' => 'video_url', 'label' => 'Video URL', 'type' => 'text'],
            ['name' => 'is_featured', 'label' => 'Feature on homepage', 'type' => 'checkbox'],
            ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'code' => ['required', 'string', 'max:40', 'unique:projects,code'.($record ? ','.$record->id : '')],
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:projects,slug'.($record ? ','.$record->id : '')],
            'programme_id' => ['nullable', 'exists:programmes,id'],
            'manager_id' => ['nullable', 'exists:users,id'],
            ...$this->translatedRule('summary'),
            ...$this->translatedRule('description'),
            ...$this->linesRules('objectives'),
            'location' => ['nullable', 'string', 'max:180'],
            'district' => ['nullable', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:'.implode(',', Project::STATUSES)],
            'beneficiaries' => ['nullable', 'integer', 'min:0'],
            ...$this->translatedRule('beneficiary_description'),
            'budget' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'in:TZS,USD,EUR'],
            'funding_source' => ['nullable'],
            'image' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['string', 'max:500'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']['en'] ?? $validated['code']);

        $validated['gallery'] = array_values($validated['gallery'] ?? []);
        $validated['beneficiaries'] ??= 0;
        $validated['currency'] ??= 'TZS';
        $validated['is_featured'] ??= false;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'code' => $record->code,
            'programme' => $record->programme?->t('title'),
            'location' => $record->location,
            'status' => $record->status,
            'beneficiaries' => $record->beneficiaries,
            'milestones_count' => $record->milestones_count ?? 0,
            'edit_url' => route('admin.projects.edit', $record),
            'manage_url' => route('admin.projects.show', $record),
            'delete_url' => route('admin.projects.destroy', $record),
            'view_url' => route('projects.show', $record->slug),
        ];
    }

    protected function canDelete(Model $record): bool
    {
        return $record->campaigns()->whereHas('donations', fn ($query) => $query->where('status', 'confirmed'))->count() === 0;
    }

    protected function deleteBlockedMessage(): string
    {
        return 'This project has confirmed donations or accountability records. Archive the project instead of deleting it.';
    }

    public function show(int $project): Response
    {
        $record = Project::query()->with(['programme', 'manager', 'milestones', 'updates', 'impactIndicators'])->findOrFail($project);
        $this->authorize('update', $record);

        return Inertia::render('admin/projects/show', [
            'project' => [
                ...$this->formRecord($record),
                'title' => $record->t('title'),
                'programme' => $record->programme?->t('title'),
                'manage_url' => route('admin.projects.show', $record),
                'edit_url' => route('admin.projects.edit', $record),
                'view_url' => route('projects.show', $record->slug),
            ],
            'milestones' => $record->milestones->map(fn ($milestone) => [
                'id' => $milestone->id,
                'title' => $milestone->t('title'),
                'description' => $milestone->t('description'),
                'due_date' => $milestone->due_date?->format('Y-m-d'),
                'status' => $milestone->status,
                'completed_at' => $milestone->completed_at?->format('Y-m-d'),
            ]),
            'updates' => $record->updates->map(fn ($update) => [
                'id' => $update->id,
                'title' => $update->t('title'),
                'body' => $update->t('body'),
                'published_at' => $update->published_at?->format('Y-m-d H:i'),
                'image' => $update->image,
            ]),
            'indicators' => $record->impactIndicators->map(fn ($indicator) => [
                'id' => $indicator->id,
                'name' => $indicator->t('name'),
                'unit' => $indicator->unit,
                'target_value' => $indicator->target_value,
                'achieved_value' => $indicator->achieved_value,
                'is_verified' => $indicator->is_verified,
                'verified_at' => $indicator->verified_at?->format('d M Y'),
            ]),
            'statuses' => Project::STATUSES,
        ]);
    }

    public function storeMilestone(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.sw' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'array'],
            'description.en' => ['nullable', 'string'],
            'description.sw' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,in_progress,completed,delayed'],
            'completed_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $project->milestones()->create([
            ...$data,
            'completed_at' => $data['completed_at'] ?? ($data['status'] === 'completed' ? now() : null),
            'sort_order' => $data['sort_order'] ?? $project->milestones()->count(),
        ]);

        return back()->with('success', 'Milestone added.');
    }

    public function destroyMilestone(Project $project, Milestone $milestone)
    {
        $this->authorize('update', $project);
        abort_unless($milestone->project_id === $project->id, 404);
        $milestone->delete();

        return back()->with('success', 'Milestone removed.');
    }

    public function storeUpdate(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.sw' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'array'],
            'body.en' => ['nullable', 'string'],
            'body.sw' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'published_at' => ['nullable', 'date'],
        ]);

        $project->updates()->create([
            ...$data,
            'author_id' => $request->user()->id,
            'published_at' => $data['published_at'] ?? now(),
        ]);

        return back()->with('success', 'Project update published.');
    }

    public function destroyUpdate(Project $project, ProjectUpdate $update)
    {
        $this->authorize('update', $project);
        abort_unless($update->project_id === $project->id, 404);
        $update->delete();

        return back()->with('success', 'Project update removed.');
    }

    public function storeIndicator(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string', 'max:255'],
            'name.sw' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:40'],
            'target_value' => ['nullable', 'numeric', 'min:0'],
            'achieved_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $project->impactIndicators()->create([
            ...$data,
            'programme_id' => $project->programme_id,
            'achieved_value' => $data['achieved_value'] ?? 0,
        ]);

        return back()->with('success', 'Impact indicator added.');
    }

    public function verifyIndicator(Project $project, ImpactIndicator $indicator)
    {
        $this->authorize('approve', $project);
        abort_unless($indicator->project_id === $project->id, 404);

        $indicator->update([
            'is_verified' => ! $indicator->is_verified,
            'verified_at' => $indicator->is_verified ? null : now(),
            'verified_by' => $indicator->is_verified ? null : auth()->id(),
        ]);

        return back()->with('success', 'Impact indicator verification updated.');
    }

    public function destroyIndicator(Project $project, ImpactIndicator $indicator)
    {
        $this->authorize('update', $project);
        abort_unless($indicator->project_id === $project->id, 404);
        $indicator->delete();

        return back()->with('success', 'Impact indicator removed.');
    }

    protected function programmeOptions(): array
    {
        return Programme::query()->orderBy('sort_order')->get()
            ->mapWithKeys(fn ($programme) => [$programme->id => $programme->t('title')])->all();
    }

    protected function managerOptions(): array
    {
        return User::query()->orderBy('name')->get()
            ->mapWithKeys(fn ($user) => [$user->id => $user->name])->all();
    }
}
