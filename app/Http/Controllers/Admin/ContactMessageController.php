<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ContactMessageController extends ResourceController
{
    protected array $searchable = ['name', 'email', 'subject', 'message'];

    protected function modelClass(): string
    {
        return ContactMessage::class;
    }

    protected function module(): string
    {
        return 'messages';
    }

    protected function resourceTitle(): string
    {
        return 'Contact message';
    }

    protected function description(): string
    {
        return 'Community enquiries and messages submitted through the public website.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'From', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'subject', 'label' => 'Subject', 'type' => 'text'],
            ['key' => 'category', 'label' => 'Category', 'type' => 'text'],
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
        return ['status' => 'status', 'category' => 'category'];
    }

    protected function filterDefinitions(): array
    {
        return [
            'status' => [
                'label' => 'Status',
                'options' => [
                    ['value' => 'new', 'label' => 'New'],
                    ['value' => 'read', 'label' => 'Read'],
                    ['value' => 'replied', 'label' => 'Replied'],
                    ['value' => 'closed', 'label' => 'Closed'],
                ],
            ],
        ];
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'email' => $record->email,
            'subject' => $record->subject,
            'category' => ucfirst((string) $record->category),
            'status' => $record->status,
            'created_at' => $record->created_at?->format('d M Y'),
            'show_url' => route('admin.messages.show', $record),
        ];
    }

    public function show(ContactMessage $message): InertiaResponse
    {
        $this->authorize('view', $message);

        return Inertia::render('admin/messages/show', [
            'message' => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'phone' => $message->phone,
                'subject' => $message->subject,
                'category' => $message->category,
                'message' => $message->message,
                'status' => $message->status,
                'created_at' => $message->created_at?->format('d M Y H:i'),
                'replied_at' => $message->replied_at?->format('d M Y H:i'),
            ],
            'statuses' => ['new', 'read', 'replied', 'closed'],
        ]);
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $this->authorize('update', $message);

        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied,closed'],
        ]);

        $message->update([
            'status' => $validated['status'],
            'handled_by' => $request->user()->id,
            'replied_at' => $validated['status'] === 'replied' ? now() : $message->replied_at,
        ]);

        return back()->with('success', 'Message status updated.');
    }

    public function export()
    {
        $this->authorize('export', ContactMessage::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Category', 'Subject', 'Message', 'Status', 'Received']);

            ContactMessage::query()->orderBy('created_at')->chunk(500, function ($messages) use ($handle) {
                foreach ($messages as $message) {
                    fputcsv($handle, [
                        $message->name,
                        $message->email,
                        $message->phone,
                        $message->category,
                        $message->subject,
                        $message->message,
                        $message->status,
                        $message->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-contact-messages-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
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
