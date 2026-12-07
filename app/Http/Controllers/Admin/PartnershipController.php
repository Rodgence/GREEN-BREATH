<?php

namespace App\Http\Controllers\Admin;

use App\Models\PartnershipEnquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PartnershipController extends ResourceController
{
    protected array $searchable = ['organisation_name', 'contact_name', 'email', 'type'];

    protected function modelClass(): string
    {
        return PartnershipEnquiry::class;
    }

    protected function module(): string
    {
        return 'partnerships';
    }

    protected function resourceTitle(): string
    {
        return 'Partnership enquiry';
    }

    protected function description(): string
    {
        return 'Review partnership enquiries, assign responsible staff and track engagement status.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'organisation_name', 'label' => 'Organisation', 'type' => 'text'],
            ['key' => 'contact_name', 'label' => 'Contact', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'type', 'label' => 'Type', 'type' => 'text'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'created_at', 'label' => 'Received', 'type' => 'text'],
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

    protected function filters(): array
    {
        return ['status' => 'status', 'type' => 'type'];
    }

    protected function filterDefinitions(): array
    {
        return [
            'status' => [
                'label' => 'Status',
                'options' => [
                    ['value' => 'new', 'label' => 'New'],
                    ['value' => 'reviewing', 'label' => 'Reviewing'],
                    ['value' => 'contacted', 'label' => 'Contacted'],
                    ['value' => 'approved', 'label' => 'Approved'],
                    ['value' => 'declined', 'label' => 'Declined'],
                ],
            ],
        ];
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'organisation_name' => $record->organisation_name,
            'contact_name' => $record->contact_name,
            'email' => $record->email,
            'type' => ucfirst(str_replace('_', ' ', (string) $record->type)),
            'status' => $record->status,
            'created_at' => $record->created_at?->format('d M Y'),
            'show_url' => route('admin.partnerships.show', $record),
        ];
    }

    public function show(PartnershipEnquiry $enquiry): InertiaResponse
    {
        $this->authorize('view', $enquiry);

        return Inertia::render('admin/partnerships/show', [
            'enquiry' => [
                'id' => $enquiry->id,
                'organisation_name' => $enquiry->organisation_name,
                'contact_name' => $enquiry->contact_name,
                'email' => $enquiry->email,
                'phone' => $enquiry->phone,
                'type' => $enquiry->type,
                'message' => $enquiry->message,
                'status' => $enquiry->status,
                'internal_notes' => $enquiry->internal_notes,
                'assigned_to' => $enquiry->assigned_to,
                'assignee' => $enquiry->assignee?->name,
                'created_at' => $enquiry->created_at?->format('d M Y H:i'),
            ],
            'staff' => User::query()->where('is_active', true)->orderBy('name')->get()
                ->map(fn ($user) => ['value' => $user->id, 'label' => $user->name]),
            'statuses' => ['new', 'reviewing', 'contacted', 'approved', 'declined'],
        ]);
    }

    public function updateEnquiry(Request $request, PartnershipEnquiry $enquiry)
    {
        $this->authorize('update', $enquiry);

        $validated = $request->validate([
            'status' => ['required', 'in:new,reviewing,contacted,approved,declined'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Partnership enquiry updated.');
    }

    public function export()
    {
        $this->authorize('export', PartnershipEnquiry::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Organisation', 'Contact', 'Email', 'Phone', 'Type', 'Message', 'Status', 'Received']);

            PartnershipEnquiry::query()->orderBy('created_at')->chunk(500, function ($enquiries) use ($handle) {
                foreach ($enquiries as $enquiry) {
                    fputcsv($handle, [
                        $enquiry->organisation_name,
                        $enquiry->contact_name,
                        $enquiry->email,
                        $enquiry->phone,
                        $enquiry->type,
                        $enquiry->message,
                        $enquiry->status,
                        $enquiry->created_at?->toDateString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-partnership-enquiries-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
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
