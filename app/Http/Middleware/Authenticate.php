<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request)
{
    if (! $request->expectsJson()) {

        // Customer protected routes
        if (
            $request->routeIs('property.*') ||
            $request->routeIs('customer.*') ||
            $request->is('submit-property')
        ) {
            return route('customer.login');
        }

        // Admin routes
         if ($request->routeIs('admin.*') || $request->is('admin/*')) {
            return route('login'); // admin login
        }

        // Default fallback
        return route('customer.login');
    }
}

}
