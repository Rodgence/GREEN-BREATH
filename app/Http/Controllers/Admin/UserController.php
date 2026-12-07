<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends ResourceController
{
    protected array $searchable = ['name', 'email', 'job_title'];

    protected array $with = ['roles'];

    protected function modelClass(): string
    {
        return User::class;
    }

    protected function module(): string
    {
        return 'users';
    }

    protected function resourceTitle(): string
    {
        return 'User';
    }

    protected function description(): string
    {
        return 'Manage staff accounts, assign roles and control access to the administration CMS.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'roles', 'label' => 'Roles', 'type' => 'text'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
            ['key' => 'last_login_at', 'label' => 'Last login', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'required' => true],
            ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'required' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
            ['name' => 'job_title', 'label' => 'Job title', 'type' => 'text'],
            ['name' => 'locale', 'label' => 'Preferred language', 'type' => 'select', 'options' => ['en' => 'English', 'sw' => 'Kiswahili']],
            ['name' => 'roles', 'label' => 'Roles', 'type' => 'multiselect', 'options' => Role::query()->orderBy('name')->pluck('name', 'name')->all()],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'help' => 'Leave blank to keep the current password. Minimum 8 characters.'],
            ['name' => 'is_active', 'label' => 'Account active', 'type' => 'checkbox'],
            ['name' => 'force_password_change', 'label' => 'Require password change at next login', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($record?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'locale' => ['required', 'in:en,sw'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
            'password' => [$record ? 'nullable' : 'required', 'string', 'min:8'],
            'is_active' => ['boolean'],
            'force_password_change' => ['boolean'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $roles = $validated['roles'];
        unset($validated['roles']);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['is_active'] ??= false;
        $validated['force_password_change'] ??= false;
        $validated['locale'] ??= 'en';

        return [...$validated, '_roles' => $roles];
    }

    protected function afterSave(Model $record, array $data): void
    {
        if (isset($data['_roles'])) {
            $record->syncRoles($data['_roles']);
        }
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate($this->rules());
        $roles = $validated['roles'];
        unset($validated['roles']);
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        $user->syncRoles($roles);

        return redirect()->route('admin.users.edit', $user)->with('success', 'User account created.');
    }

    public function update(Request $request, int $record)
    {
        $this->authorize('update', User::class);

        $user = User::query()->findOrFail($record);
        $validated = $request->validate($this->rules($user));
        $roles = $validated['roles'];
        unset($validated['roles']);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        if ($user->id === $request->user()->id && ! ($validated['is_active'] ?? false)) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update($validated);
        $user->syncRoles($roles);

        return back()->with('success', 'User account updated.');
    }

    protected function formRecord(Model $model): array
    {
        $data = parent::formRecord($model);
        $data['roles'] = $model->getRoleNames()->all();

        return $data;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'email' => $record->email,
            'roles' => $record->roles->pluck('name')->map(fn ($role) => str_replace('-', ' ', ucfirst($role)))->implode(', '),
            'is_active' => (bool) $record->is_active,
            'last_login_at' => $record->last_login_at?->format('d M Y H:i'),
            'edit_url' => route('admin.users.edit', $record),
            'delete_url' => route('admin.users.destroy', $record),
        ];
    }

    protected function canDelete(Model $record): bool
    {
        if ($record->id === auth()->id()) {
            return false;
        }

        if ($record->hasRole('super-admin') && User::role('super-admin')->count() <= 1) {
            return false;
        }

        return true;
    }

    protected function deleteBlockedMessage(): string
    {
        return 'This account cannot be deleted. You cannot delete your own account or the last super administrator.';
    }
}
