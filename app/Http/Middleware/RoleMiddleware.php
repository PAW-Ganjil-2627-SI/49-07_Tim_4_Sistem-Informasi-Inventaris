<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow only authenticated users whose role matches one of the supplied roles.
     * Example: ->middleware('role:admin,staff').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        abort_unless(in_array($user->role, $roles, true), 403, 'Kamu tidak memiliki izin untuk mengakses halaman ini.');

        return $next($request);
    }
}
