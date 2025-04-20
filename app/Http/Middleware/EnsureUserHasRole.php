<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Fix: explode kalau hanya ada 1 parameter dan ada koma
        if (count($roles) === 1 && str_contains($roles[0], ',')) {
            $roles = explode(',', $roles[0]);
            dd($roles);
        }
    
        if (!in_array($request->user()?->role, $roles)) {
            abort(403, 'Unauthorized action.');
        }
    
        return $next($request);
    }
}
