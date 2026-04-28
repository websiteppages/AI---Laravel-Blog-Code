<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        // Check custom maintenance mode from settings
        if (Setting::get('maintenance_mode') === '1') {
            // Allow: admins, admin routes, auth routes, assets
            $isAdmin    = auth()->check() && auth()->user()->isAdmin();
            $isAdminRoute  = $request->routeIs('admin.*');
            $isAuthRoute   = $request->routeIs('login', 'logout', 'register');

            if (!$isAdmin && !$isAdminRoute && !$isAuthRoute) {
                return response()->view('errors.maintenance', [
                    'message' => Setting::get(
                        'maintenance_message',
                        "We're performing scheduled maintenance. We'll be back shortly!"
                    ),
                ], 503);
            }
        }

        return $next($request);
    }
}
