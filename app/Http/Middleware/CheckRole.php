<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // cek user login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // cek apakah role user sesuai
        if (!in_array($request->user()->role, $roles)) {
            abort(403, 'Maaf Juragan, area ini khusus untuk: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}