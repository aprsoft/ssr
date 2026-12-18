<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stancl\Tenancy\Middleware\ScopeSessions;

final class EnsureTenantSessionIsValid
{
    public function handle(Request $request, Closure $next)
    {
        if (tenant() === null) {
            return $next($request);
        }

        return app(ScopeSessions::class)->handle($request, function (Request $request) use ($next) {
            $guard = Auth::guard('tenant');
            $user = $guard->user();

            if ($user !== null && ! $user->is_active) {
                $guard->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                abort(403);
            }

            return $next($request);
        });
    }
}
