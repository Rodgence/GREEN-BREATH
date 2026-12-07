<?php

namespace App\Support;

class Permissions
{
    public const MODULES = [
        'pages' => 'Pages & Page Builder',
        'menus' => 'Menus & Navigation',
        'programmes' => 'Programmes',
        'projects' => 'Projects & Milestones',
        'impact' => 'Impact Management',
        'campaigns' => 'Donation Campaigns',
        'donations' => 'Donations & Transactions',
        'donors' => 'Donors',
        'volunteers' => 'Volunteers',
        'partnerships' => 'Partnerships',
        'articles' => 'News & Articles',
        'gallery' => 'Gallery & Media',
        'publications' => 'Publications',
        'messages' => 'Contact & Enquiries',
        'subscribers' => 'Newsletter Subscribers',
        'team' => 'Team & Leadership',
        'reports' => 'Reports & Analytics',
        'users' => 'Users, Roles & Permissions',
        'settings' => 'Website Settings',
        'audit' => 'Audit Logs',
    ];

    public const ACTIONS = [
        'view' => 'View',
        'create' => 'Create',
        'update' => 'Update',
        'delete' => 'Delete',
        'publish' => 'Publish',
        'approve' => 'Approve',
        'export' => 'Export',
        'finance' => 'Financial operations',
    ];

    public static function all(): array
    {
        $permissions = [];

        foreach (array_keys(self::MODULES) as $module) {
            foreach (array_keys(self::ACTIONS) as $action) {
                $permissions[] = $module.'.'.$action;
            }
        }

        return $permissions;
    }

    public static function roles(): array
    {
        $all = self::all();

        $viewAll = array_values(array_filter($all, fn ($p) => str_ends_with($p, '.view')));
        $exportAll = array_values(array_filter($all, fn ($p) => str_ends_with($p, '.export')));

        return [
            'super-admin' => $all,
            'management' => array_values(array_unique(array_merge(
                $all,
                [],
            ))),
            'finance' => array_values(array_filter($all, function ($permission) {
                $module = explode('.', $permission)[0];

                return in_array($module, ['campaigns', 'donations', 'donors', 'reports'], true);
            })),
            'project-manager' => array_values(array_filter($all, function ($permission) {
                $module = explode('.', $permission)[0];

                return in_array($module, ['projects', 'impact', 'programmes', 'volunteers', 'partnerships', 'reports', 'gallery'], true)
                    && ! str_ends_with($permission, '.delete');
            })),
            'content-editor' => array_values(array_filter($all, function ($permission) {
                $module = explode('.', $permission)[0];

                return in_array($module, ['pages', 'menus', 'articles', 'gallery', 'publications', 'team', 'programmes', 'settings', 'messages'], true)
                    && ! in_array($permission, ['settings.finance', 'settings.delete', 'users.delete'], true);
            })),
            'volunteer-coordinator' => array_values(array_filter($all, function ($permission) {
                $module = explode('.', $permission)[0];

                return in_array($module, ['volunteers', 'partnerships', 'messages', 'subscribers', 'reports'], true)
                    && ! str_ends_with($permission, '.delete');
            })),
            'auditor' => array_values(array_unique(array_merge($viewAll, $exportAll, ['audit.view']))),
        ];
    }

    public static function roleLabels(): array
    {
        return [
            'super-admin' => 'Super Administrator',
            'management' => 'Executive Director / Management',
            'finance' => 'Finance Officer',
            'project-manager' => 'Project Manager',
            'content-editor' => 'Content Editor',
            'volunteer-coordinator' => 'Volunteer Coordinator',
            'auditor' => 'Auditor / Viewer',
        ];
    }
}
