<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::all() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (Permissions::roles() as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($permissions);
        }

        $accounts = [
            ['name' => 'Executive Director', 'email' => 'director@greenbreath.org', 'job_title' => 'Executive Director', 'role' => 'super-admin'],
            ['name' => 'Programme Management', 'email' => 'management@greenbreath.org', 'job_title' => 'Programme Director', 'role' => 'management'],
            ['name' => 'Finance Officer', 'email' => 'finance@greenbreath.org', 'job_title' => 'Finance Officer', 'role' => 'finance'],
            ['name' => 'Project Manager', 'email' => 'projects@greenbreath.org', 'job_title' => 'Project Manager', 'role' => 'project-manager'],
            ['name' => 'Content Editor', 'email' => 'editor@greenbreath.org', 'job_title' => 'Communications Officer', 'role' => 'content-editor'],
            ['name' => 'Volunteer Coordinator', 'email' => 'volunteers@greenbreath.org', 'job_title' => 'Volunteer Coordinator', 'role' => 'volunteer-coordinator'],
            ['name' => 'Auditor', 'email' => 'auditor@greenbreath.org', 'job_title' => 'Internal Auditor', 'role' => 'auditor'],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('GreenBreath@2026'),
                    'job_title' => $account['job_title'],
                    'is_active' => true,
                    'locale' => 'en',
                ],
            );

            $user->syncRoles([$account['role']]);
        }
    }
}
