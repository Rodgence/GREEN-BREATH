<?php

namespace App\Policies;

use App\Models\User;

abstract class ModulePolicy
{
    protected string $module;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isSuperAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can($this->module.'.view');
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.view');
    }

    public function create(User $user): bool
    {
        return $user->can($this->module.'.create');
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.update');
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.delete');
    }

    public function restore(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.delete');
    }

    public function forceDelete(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.delete');
    }

    public function publish(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.publish');
    }

    public function approve(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.approve');
    }

    public function export(User $user): bool
    {
        return $user->can($this->module.'.export');
    }

    public function finance(User $user, mixed $model = null): bool
    {
        return $user->can($this->module.'.finance');
    }
}
