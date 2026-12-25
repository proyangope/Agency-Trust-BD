<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->is('admin', 'admin/*')
                ? redirect()->route('admin.login')
                : redirect()->route('login');
        }

        $userRole = $user->role?->value;

        if (! $userRole || ! in_array($userRole, $roles, true)) {
            abort(403, 'Access denied for your account role.');
        }

        return $next($request);
    }
}
