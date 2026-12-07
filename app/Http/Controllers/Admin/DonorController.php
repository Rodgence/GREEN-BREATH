<?php

namespace App\Http\Controllers\Admin;

use App\Models\Donor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DonorController extends ResourceController
{
    protected array $searchable = ['name', 'email', 'organisation_name', 'phone'];

    protected array $withCount = ['donations'];

    protected array $defaultOrder = ['created_at', 'desc'];

    protected function modelClass(): string
    {
        return Donor::class;
    }

    protected function module(): string
    {
        return 'donors';
    }

    protected function resourceTitle(): string
    {
        return 'Donor';
    }

    protected function description(): string
    {
        return 'Donor records are created automatically from donations and can be viewed by authorised staff.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Donor', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'type', 'label' => 'Type', 'type' => 'badge'],
            ['key' => 'donations_count', 'label' => 'Donations', 'type' => 'number'],
            ['key' => 'total_given', 'label' => 'Total given', 'type' => 'text'],
            ['key' => 'created_at', 'label' => 'Since', 'type' => 'text'],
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

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Donor::class);

        $query = Donor::query()->withCount(['donations as donations_count', 'donations as confirmed_total' => fn ($q) => $q->where('status', 'confirmed')]);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('organisation_name', 'like', "%{$search}%"));
        }

        $records = $query->latest()->paginate(20)->withQueryString()->through(fn ($donor) => [
            'id' => $donor->id,
            'name' => $donor->displayName(),
            'email' => $donor->email,
            'type' => $donor->type,
            'donations_count' => $donor->donations_count,
            'total_given' => number_format((float) $donor->donations()->where('status', 'confirmed')->sum('amount')).' TZS',
            'created_at' => $donor->created_at?->format('d M Y'),
            'show_url' => route('admin.donors.show', $donor),
        ]);

        return Inertia::render('admin/resources/index', [
            'resource' => [
                ...$this->resourcePayload(),
                'canCreate' => false,
                'showUrlKey' => 'show_url',
            ],
            'records' => $records,
            'filters' => $request->only(['q']),
            'filterDefinitions' => [],
        ]);
    }

    public function show(int $donor): Response
    {
        $record = Donor::query()->with(['donations' => fn ($query) => $query->latest()])->findOrFail($donor);
        $this->authorize('view', $record);

        return Inertia::render('admin/donors/show', [
            'donor' => [
                'id' => $record->id,
                'name' => $record->displayName(),
                'email' => $record->email,
                'phone' => $record->phone,
                'type' => $record->type,
                'organisation_name' => $record->organisation_name,
                'country' => $record->country,
                'created_at' => $record->created_at?->format('d M Y'),
            ],
            'donations' => $record->donations->map(fn ($donation) => [
                'reference' => $donation->reference,
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'status' => $donation->status,
                'campaign' => $donation->campaign?->t('title'),
                'created_at' => $donation->created_at?->format('d M Y'),
                'url' => route('admin.donations.show', $donation),
            ]),
            'total_given' => (float) $record->donations->where('status', 'confirmed')->sum('amount'),
        ]);
    }

    public function create(): Response
    {
        abort(404);
    }

    public function edit(int $record): Response
    {
        abort(404);
    }
}
