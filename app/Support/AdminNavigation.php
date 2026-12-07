<?php

namespace App\Support;

class AdminNavigation
{
    public static function items(): array
    {
        return [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'LayoutDashboard', 'permission' => null],
            ['label' => 'Pages & Page Builder', 'route' => 'admin.pages.index', 'icon' => 'FileText', 'permission' => 'pages.view'],
            ['label' => 'Menus & Navigation', 'route' => 'admin.menus.index', 'icon' => 'Menu', 'permission' => 'menus.view'],
            ['label' => 'Programmes', 'route' => 'admin.programmes.index', 'icon' => 'Leaf', 'permission' => 'programmes.view'],
            ['label' => 'Projects & Milestones', 'route' => 'admin.projects.index', 'icon' => 'MapPin', 'permission' => 'projects.view'],
            ['label' => 'Impact Management', 'route' => 'admin.impact.index', 'icon' => 'TrendingUp', 'permission' => 'impact.view'],
            ['label' => 'Donation Campaigns', 'route' => 'admin.campaigns.index', 'icon' => 'Target', 'permission' => 'campaigns.view'],
            ['label' => 'Donations & Transactions', 'route' => 'admin.donations.index', 'icon' => 'HandCoins', 'permission' => 'donations.view'],
            ['label' => 'Donors', 'route' => 'admin.donors.index', 'icon' => 'Users', 'permission' => 'donors.view'],
            ['label' => 'Volunteers', 'route' => 'admin.volunteers.index', 'icon' => 'HeartHandshake', 'permission' => 'volunteers.view'],
            ['label' => 'Partnerships', 'route' => 'admin.partnerships.index', 'icon' => 'Building2', 'permission' => 'partnerships.view'],
            ['label' => 'News & Articles', 'route' => 'admin.articles.index', 'icon' => 'Newspaper', 'permission' => 'articles.view'],
            ['label' => 'Gallery & Media Library', 'route' => 'admin.gallery.index', 'icon' => 'Images', 'permission' => 'gallery.view'],
            ['label' => 'Publications', 'route' => 'admin.publications.index', 'icon' => 'BookOpen', 'permission' => 'publications.view'],
            ['label' => 'Contact & Community Enquiries', 'route' => 'admin.messages.index', 'icon' => 'Mail', 'permission' => 'messages.view'],
            ['label' => 'Newsletter Subscribers', 'route' => 'admin.subscribers.index', 'icon' => 'Send', 'permission' => 'subscribers.view'],
            ['label' => 'Team & Leadership', 'route' => 'admin.team.index', 'icon' => 'UserRound', 'permission' => 'team.view'],
            ['label' => 'Reports & Analytics', 'route' => 'admin.reports.index', 'icon' => 'BarChart3', 'permission' => 'reports.view'],
            ['label' => 'Users, Roles & Permissions', 'route' => 'admin.users.index', 'icon' => 'ShieldCheck', 'permission' => 'users.view'],
            ['label' => 'Audit Logs', 'route' => 'admin.audit.index', 'icon' => 'ScrollText', 'permission' => 'audit.view'],
            ['label' => 'Website Settings', 'route' => 'admin.settings.index', 'icon' => 'Settings', 'permission' => 'settings.view'],
        ];
    }
}
