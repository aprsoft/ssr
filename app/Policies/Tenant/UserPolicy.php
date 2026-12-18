<?php

declare(strict_types=1);

namespace App\Policies\Tenant;

use App\Models\Tenant\User;

final class UserPolicy
{
    private function allowed(User $actor, string $permission): bool
    {
        return tenant() !== null && $actor->is_active && ! $actor->trashed()
            && ($actor->hasRole('SuperAdmin', 'tenant') || $actor->can('tenant.users.'.$permission));
    }

    private function manageable(User $actor, User $target): bool
    {
        if ((int) $target->getKey() === 1) {
            return false;
        }

        if ($actor->hasRole('SuperAdmin', 'tenant')) {
            return true;
        }

        if ($target->hasRole('SuperAdmin', 'tenant')) {
            return false;
        }

        $allowed = $actor->getAllPermissions()->where('guard_name', 'tenant')->pluck('name');

        return $target->getAllPermissions()->every(
            fn ($permission) => $permission->guard_name === 'tenant' && $allowed->containsStrict($permission->name)
        );
    }

    public function viewAny(User $actor): bool
    {
        return $this->allowed($actor, 'index');
    }

    public function view(User $actor, User $target): bool
    {
        return $this->viewAny($actor) && $this->manageable($actor, $target);
    }

    public function create(User $actor): bool
    {
        return $this->allowed($actor, 'create');
    }

    public function manage(User $actor, User $target): bool
    {
        return $this->allowed($actor, 'edit') && $this->manageable($actor, $target)
            && ! $actor->is($target);
    }

    public function update(User $actor, User $target): bool
    {
        return $this->manage($actor, $target) && ! $target->trashed();
    }

    public function suspend(User $actor, User $target): bool
    {
        return $this->update($actor, $target) && $this->allowed($actor, 'destroy');
    }

    public function restore(User $actor, User $target): bool
    {
        return $this->manage($actor, $target) && $target->trashed() && $this->allowed($actor, 'destroy');
    }

    public function delete(User $actor, User $target): bool
    {
        return false;
    }

    public function forceDelete(User $actor, User $target): bool
    {
        return false;
    }
}
