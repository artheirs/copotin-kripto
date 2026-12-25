<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Rute /penjual/* butuh peran penjual, rute /admin/* butuh peran admin. */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()?->hasRole($role)) {
            if ($role === 'penjual') {
                return redirect()->route('seller.start');
            }
            abort(403, 'Halaman ini hanya untuk '.$role.'.');
        }

        return $next($request);
    }
}
