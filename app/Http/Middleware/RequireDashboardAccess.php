<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireDashboardAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check permission using Spatie
        if (!auth()->user()->hasPermissionTo('access dashboard')) {
            abort(403, 'You do not have permission to access the admin panel.');
        }

        return $next($request);
    }
}
