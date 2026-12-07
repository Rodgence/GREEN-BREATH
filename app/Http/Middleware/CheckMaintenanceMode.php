<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()?->can('settings.view')) {
            return $next($request);
        }

        if ($request->is('admin', 'admin/*', 'login', 'logout', 'up', 'storage/*', 'webhooks/*')) {
            return $next($request);
        }

        try {
            if (Setting::get('maintenance_mode', false)) {
                return response()->view('errors.503', [], 503);
            }
        } catch (\Throwable) {
            //
        }

        return $next($request);
    }
}
