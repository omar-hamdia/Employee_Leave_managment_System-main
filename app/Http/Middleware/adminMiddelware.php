<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class adminMiddelware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            abort(403, 'Unauthorized for you');
        }

        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized for you');
        }

        return $next($request);
    }
}
