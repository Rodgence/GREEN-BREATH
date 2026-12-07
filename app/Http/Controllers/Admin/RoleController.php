<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): Response
    {
        abort_unless(auth()->user()->can('users.view'), 403);

        $roles = Role::query()->withCount(['users', 'permissions'])->orderBy('name')->get();

        return Inertia::render('admin/roles/index', [
            'roles' => $roles->map(fn ($role) => [
                'id' => $role->id,
                'name' => $role->name,
                'label' => Permissions::roleLabels()[$role->name] ?? $role->name,
                'users_count' => $role->users_count,
                'permissions_count' => $role->permissions_count,
                'permissions' => $role->permissions->pluck('name'),
                'update_url' => route('admin.roles.update', $role),
                'locked' => $role->name === 'super-admin',
            ]),
            'modules' => Permissions::MODULES,
            'actions' => Permissions::ACTIONS,
            'allPermissions' => Permissions::all(),
            'canUpdate' => auth()->user()->can('users.update'),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        abort_unless(auth()->user()->can('users.update'), 403);

        if ($role->name === 'super-admin') {
            return back()->with('error', 'The Super Administrator role always has full access and cannot be restricted.');
        }

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return back()->with('success', 'Role permissions updated.');
    }
}
