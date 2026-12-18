<?php

declare(strict_types=1);

namespace App\Policies\Central;

use App\Models\Central\User;

final class UserPolicy
{
    private function allowed(User $actor, string $permission): bool
    {
        return tenant() === null && ! $actor->trashed()
            && ($actor->hasRole('SuperAdmin', 'web') || $actor->can('central.users.'.$permission));
    }

    private function manageable(User $actor, User $target): bool
    {
        if ((int) $target->getKey() === 1) {
            return false;
        }

        if ($actor->hasRole('SuperAdmin', 'web')) {
            return true;
        }

        if ($target->hasRole('SuperAdmin', 'web')) {
            return false;
        }

        $allowed = $actor->getAllPermissions()->where('guard_name', 'web')->pluck('name');

        return $target->getAllPermissions()->every(
            fn ($permission) => $permission->guard_name === 'web' && $allowed->containsStrict($permission->name)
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
