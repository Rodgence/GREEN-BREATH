<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

abstract class ResourceController extends Controller
{
    protected int $perPage = 15;

    protected array $searchable = [];

    protected array $with = [];

    protected array $withCount = [];

    protected array $defaultOrder = ['created_at', 'desc'];

    abstract protected function modelClass(): string;

    abstract protected function module(): string;

    abstract protected function resourceTitle(): string;

    abstract protected function columns(): array;

    abstract protected function fields(): array;

    abstract protected function rules(?Model $record = null): array;

    protected function description(): string
    {
        return '';
    }

    protected function map(Model $record): array
    {
        return $record->toArray();
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        return $validated;
    }

    protected function afterSave(Model $record, array $data): void
    {
        //
    }

    protected function canDelete(Model $record): bool
    {
        return true;
    }

    protected function deleteBlockedMessage(): string
    {
        return 'This record cannot be deleted because related records exist. Archive it instead.';
    }

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', $this->modelClass());

        $class = $this->modelClass();
        $query = $class::query()->with($this->with);

        if ($this->withCount !== []) {
            $query->withCount($this->withCount);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($query) use ($search) {
                foreach ($this->searchable as $column) {
                    $query->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        foreach ($this->filters() as $key => $filter) {
            $value = $request->query($key);
            if (filled($value)) {
                $query->where($key, $value);
            }
        }

        $records = $query->orderBy(...$this->defaultOrder)
            ->paginate($this->perPage)
            ->withQueryString()
            ->through(fn (Model $record) => $this->map($record));

        return Inertia::render('admin/resources/index', [
            'resource' => $this->resourcePayload(),
            'records' => $records,
            'filters' => $request->only(array_keys($this->filters())),
            'filterDefinitions' => $this->filterDefinitions(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', $this->modelClass());

        return Inertia::render('admin/resources/form', [
            'resource' => $this->resourcePayload(),
            'fields' => $this->fields(),
            'record' => null,
            'action' => route($this->routeName('store')),
            'method' => 'post',
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', $this->modelClass());

        $validated = $request->validate($this->rules());
        $class = $this->modelClass();
        $record = $class::create($this->prepareData($validated));
        $this->afterSave($record, $validated);

        return redirect()->route($this->routeName('edit'), $record)
            ->with('success', $this->resourceTitle().' created successfully.');
    }

    public function edit(int $record): Response
    {
        $class = $this->modelClass();
        $model = $class::query()->with($this->with)->findOrFail($record);
        $this->authorize('update', $model);

        return Inertia::render('admin/resources/form', [
            'resource' => $this->resourcePayload(),
            'fields' => $this->fields(),
            'record' => $this->formRecord($model),
            'action' => route($this->routeName('update'), $model),
            'method' => 'put',
        ]);
    }

    public function update(Request $request, int $record)
    {
        $class = $this->modelClass();
        $model = $class::query()->findOrFail($record);
        $this->authorize('update', $model);

        $validated = $request->validate($this->rules($model));
        $model->update($this->prepareData($validated, $model));
        $this->afterSave($model, $validated);

        return back()->with('success', $this->resourceTitle().' updated successfully.');
    }

    public function destroy(int $record)
    {
        $class = $this->modelClass();
        $model = $class::query()->findOrFail($record);
        $this->authorize('delete', $model);

        if (! $this->canDelete($model)) {
            return back()->with('error', $this->deleteBlockedMessage());
        }

        $model->delete();

        return redirect()->route($this->routeName('index'))
            ->with('success', $this->resourceTitle().' deleted successfully.');
    }

    protected function formRecord(Model $model): array
    {
        $data = $model->toArray();

        foreach ($this->fields() as $field) {
            if (($field['type'] ?? null) === 'password') {
                unset($data[$field['name']]);
            }
        }

        return $data;
    }

    protected function resourcePayload(): array
    {
        return [
            'key' => $this->module(),
            'title' => $this->resourceTitle(),
            'description' => $this->description(),
            'baseUrl' => route($this->routeName('index')),
            'createUrl' => Route::has($this->routeName('create')) ? route($this->routeName('create')) : null,
            'canCreate' => (auth()->user()?->can($this->module().'.create') ?? false) && Route::has($this->routeName('create')),
            'columns' => $this->columns(),
            'searchable' => $this->searchable,
        ];
    }

    protected function routeName(string $action): string
    {
        return 'admin.'.$this->module().'.'.$action;
    }

    protected function filters(): array
    {
        return [];
    }

    protected function filterDefinitions(): array
    {
        return [];
    }

    protected function translatedRule(string $field, bool $required = false, string $type = 'string', int $max = 255): array
    {
        $base = [$required ? 'required' : 'nullable', $type];

        if ($type === 'string' && $max > 0) {
            $base[] = 'max:'.$max;
        }

        return [
            $field.'.en' => $base,
            $field.'.sw' => ['nullable', $type],
        ];
    }

    protected function linesRules(string $field, bool $required = false): array
    {
        return [
            $field.'.en' => [$required ? 'required' : 'nullable', 'array'],
            $field.'.en.*' => ['string'],
            $field.'.sw' => ['nullable', 'array'],
            $field.'.sw.*' => ['string'],
        ];
    }

    protected function slug(string $value): string
    {
        return Str::slug($value) ?: Str::lower(Str::random(8));
    }
}
