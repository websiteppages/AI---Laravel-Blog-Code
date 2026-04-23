<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;

class UserPolicy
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
        return $user->hasPermissionTo(Permission::ViewUsers->value);
    }

    public function view(User $user, User $target): bool
    {
        // Own profile → always view
        return $user->id === $target->id
            || $user->hasPermissionTo(Permission::ViewUsers->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreateUsers->value);
    }

    public function update(User $user, User $target): bool
    {
        // Own profile → always edit
        if ($user->id === $target->id) {
            return true;
        }

        return $user->hasPermissionTo(Permission::EditUsers->value);
    }

    public function delete(User $user, User $target): bool
    {
        // Yourself delete செய்யக்கூடாது
        if ($user->id === $target->id) {
            return false;
        }

        // Owner delete செய்யக்கூடாது
        if ($target->hasRole('owner')) {
            return false;
        }

        return $user->hasPermissionTo(Permission::DeleteUsers->value);
    }
}
