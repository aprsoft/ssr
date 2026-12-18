<?php

declare(strict_types=1);

namespace App\Support\Users;

use App\Models\Central\User as CentralUser;
use App\Models\Tenant\User as TenantUser;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

final class AssignableRoles
{
    public static function forGuard(string $guard): Collection
    {
        abort_unless(in_array($guard, ['web', 'tenant'], true), 403);

        $actor = auth($guard)->user();
        abort_unless(
            ($guard === 'web' && tenant() === null && $actor instanceof CentralUser)
            || ($guard === 'tenant' && tenant() !== null && $actor instanceof TenantUser && $actor->is_active),
            403
        );

        $roles = Role::query()
            ->where('guard_name', $guard)
            ->when($guard === 'tenant', fn ($query) => $query->where('name', '!=', 'inactive'))
            ->with('permissions')
            ->orderBy('name')
            ->get();

        if ($actor->hasRole('SuperAdmin', $guard)) {
            return $roles;
        }

        $allowed = $actor->getAllPermissions()->where('guard_name', $guard)->pluck('name');

        return $roles->filter(
            fn (Role $role) => $role->name !== 'SuperAdmin'
                && $role->permissions->every(
                    fn ($permission) => $permission->guard_name === $guard && $allowed->containsStrict($permission->name)
                )
        )->values();
    }
}
