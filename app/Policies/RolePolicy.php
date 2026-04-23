<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('owner')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(Permission::ViewRoles->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreateRoles->value);
    }

    public function update(User $user, Role $role): bool
    {
        // Protected roles edit செய்யக்கூடாது
        if (in_array($role->name, ['owner'])) {
            return false;
        }

        return $user->hasPermissionTo(Permission::EditRoles->value);
    }

    public function delete(User $user, Role $role): bool
    {
        // Protected roles delete செய்யக்கூடாது
        if (in_array($role->name, ['owner', 'admin', 'reader'])) {
            return false;
        }

        // Users உள்ள role delete செய்யக்கூடாது
        if ($role->users()->count() > 0) {
            return false;
        }

        return $user->hasPermissionTo(Permission::DeleteRoles->value);
    }

    public function assign(User $user): bool
    {
        return $user->hasPermissionTo(Permission::AssignRoles->value);
    }
}
