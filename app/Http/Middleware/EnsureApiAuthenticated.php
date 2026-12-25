<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('api_token') || ! session('api_user')) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        return $next($request);
    }
}
