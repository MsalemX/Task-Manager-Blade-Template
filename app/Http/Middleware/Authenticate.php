<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // Minimal placeholder: allow the request through.
        // Replace with real auth logic if you enable authentication.
        return $next($request);
    }
}
