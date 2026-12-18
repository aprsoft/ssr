<?php

declare(strict_types=1);

namespace App\Support\Users;

final class RoleAdministration
{
    public static function authorize(string $guard): void
    {
        $actor = auth($guard)->user();

        abort_unless(
            ($guard === 'web' && tenant() === null && $actor instanceof \App\Models\Central\User
                && $actor->hasRole('SuperAdmin', 'web'))
            || ($guard === 'tenant' && tenant() !== null && $actor instanceof \App\Models\Tenant\User
                && $actor->is_active && $actor->hasRole('SuperAdmin', 'tenant')),
            403
        );
    }
}
