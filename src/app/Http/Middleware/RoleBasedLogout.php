<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedLogout
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && session()->has('session_expired')) {
            $role = Auth::guard('web')->user()->roles()->first()->name ?? 'default';
            Auth::guard('web')->logout();

            $redirectRoutes = [
                'admin' => 'admin.login',
                'marketing' => 'marketing.login',
                'default' => 'login',
            ];

            return redirect()->route($redirectRoutes[$role] ?? $redirectRoutes['default'])->withFlash([
                'type' => 'warning',
                'title' => 'Session expired',
                'message' => 'Session expired. Please log in again.',
            ]);
        }

        return $next($request);
    }
}
