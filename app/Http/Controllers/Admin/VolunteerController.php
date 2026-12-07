<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use App\Models\Volunteer;
use App\Models\VolunteerAssignment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class VolunteerController extends ResourceController
{
    protected array $searchable = ['first_name', 'last_name', 'email', 'phone', 'location'];

    protected array $withCount = ['assignments'];

    protected function modelClass(): string
    {
        return Volunteer::class;
    }

    protected function module(): string
    {
        return 'volunteers';
    }

    protected function resourceTitle(): string
    {
        return 'Volunteer';
    }

    protected function description(): string
    {
        return 'Review volunteer applications, approve participation and assign volunteers to projects.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Volunteer', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'assignments_count', 'label' => 'Assignments', 'type' => 'number'],
            ['key' => 'created_at', 'label' => 'Applied', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [];
    }

    protected function rules(?Model $record = null): array
    {
        return [];
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->fullName(),
            'email' => $record->email,
            'location' => $record->location,
            'status' => $record->status,
            'assignments_count' => $record->assignments_count ?? 0,
            'created_at' => $record->created_at?->format('d M Y'),
            'show_url' => route('admin.volunteers.show', $record),
        ];
    }

    protected function filters(): array
    {
        return ['status' => 'status'];
    }

    protected function filterDefinitions(): array
    {
        return [
            'status' => [
                'label' => 'Status',
                'options' => [
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'approved', 'label' => 'Approved'],
                    ['value' => 'declined', 'label' => 'Declined'],
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                ],
            ],
        ];
    }

    public function show(Volunteer $volunteer): InertiaResponse
    {
        $this->authorize('view', $volunteer);
        $volunteer->load(['assignments.project', 'reviewer']);

        return Inertia::render('admin/volunteers/show', [
            'volunteer' => [
                'id' => $volunteer->id,
                'name' => $volunteer->fullName(),
                'email' => $volunteer->email,
                'phone' => $volunteer->phone,
                'location' => $volunteer->location,
                'skills' => $volunteer->skills ?? [],
                'availability' => $volunteer->availability,
                'preferred_activities' => $volunteer->preferred_activities ?? [],
                'consent' => $volunteer->consent,
                'status' => $volunteer->status,
                'notes' => $volunteer->notes,
                'reviewed_by' => $volunteer->reviewer?->name,
                'reviewed_at' => $volunteer->reviewed_at?->format('d M Y H:i'),
                'created_at' => $volunteer->created_at?->format('d M Y H:i'),
            ],
            'assignments' => $volunteer->assignments->map(fn ($assignment) => [
                'id' => $assignment->id,
                'project' => $assignment->project?->t('title'),
                'role' => $assignment->role,
                'start_date' => $assignment->start_date?->format('d M Y'),
                'end_date' => $assignment->end_date?->format('d M Y'),
                'status' => $assignment->status,
            ]),
            'projects' => Project::query()->where('status', '!=', 'archived')->orderBy('code')->get()
                ->map(fn ($project) => ['value' => $project->id, 'label' => $project->code.' - '.$project->t('title')]),
        ]);
    }

    public function updateStatus(Request $request, Volunteer $volunteer)
    {
        $this->authorize('update', $volunteer);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,declined,active,inactive'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $volunteer->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $volunteer->notes,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Volunteer status updated.');
    }

    public function assign(Request $request, Volunteer $volunteer)
    {
        $this->authorize('update', $volunteer);

        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'role' => ['nullable', 'string', 'max:120'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        VolunteerAssignment::create([
            ...$validated,
            'volunteer_id' => $volunteer->id,
            'status' => 'assigned',
        ]);

        if ($volunteer->status === 'approved') {
            $volunteer->update(['status' => 'active']);
        }

        return back()->with('success', 'Volunteer assigned to project.');
    }

    public function export()
    {
        $this->authorize('export', Volunteer::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Location', 'Skills', 'Availability', 'Status', 'Applied']);

            Volunteer::query()->orderBy('created_at')->chunk(500, function ($volunteers) use ($handle) {
                foreach ($volunteers as $volunteer) {
                    fputcsv($handle, [
                        $volunteer->fullName(),
                        $volunteer->email,
                        $volunteer->phone,
                        $volunteer->location,
                        implode('; ', $volunteer->skills ?? []),
                        $volunteer->availability,
                        $volunteer->status,
                        $volunteer->created_at?->toDateString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-volunteers-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function create(): InertiaResponse
    {
        abort(404);
    }

    public function edit(int $record): InertiaResponse
    {
        abort(404);
    }
}
