<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class StoreFullPreviousUrl
{
    public function handle($request, Closure $next)
    {
        if ($request->isMethod('GET') && $request->header('X-Inertia')) {
            Session::put('previous_url', $request->fullUrl());
        }
        return $next($request);
    }
}
