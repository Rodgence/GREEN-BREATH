<?php

namespace App\Http\Middleware;

use App\Providers\AppServiceProvider;
use App\Support\AdminNavigation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return array_merge(parent::share($request), [
            'name' => config('app.name'),
            'locale' => app()->getLocale(),
            'locales' => [
                'en' => 'English',
                'sw' => 'Kiswahili',
            ],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'job_title' => $user->job_title,
                    'avatar' => $user->avatar,
                    'initials' => $user->initials(),
                    'roles' => $user->getRoleNames(),
                    'permissions' => $user->getAllPermissions()->pluck('name'),
                    'mfa_enabled' => $user->hasMfaEnabled(),
                ] : null,
            ],
            'settings' => fn () => AppServiceProvider::publicSettings(),
            'menus' => fn () => [
                'main' => AppServiceProvider::menuTree('main'),
                'footer' => AppServiceProvider::menuTree('footer'),
                'legal' => AppServiceProvider::menuTree('legal'),
            ],
            'adminNav' => fn () => collect(AdminNavigation::items())
                ->filter(fn ($item) => $item['permission'] === null || ($user?->can($item['permission']) ?? false))
                ->map(fn ($item) => [
                    ...$item,
                    'url' => route($item['route']),
                    'active' => request()->routeIs($item['route']) || request()->routeIs($item['route'].'*'),
                ])
                ->values(),
            'flash' => [
                'success' => fn () => Session::get('success'),
                'error' => fn () => Session::get('error'),
                'status' => fn () => Session::get('status'),
            ],
        ]);
    }
}
