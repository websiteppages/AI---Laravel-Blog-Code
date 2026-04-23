<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('owner')) return true;
        return null;
    }

    // ✅ 'view categories' — enum-ல் உள்ளது
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(Permission::ViewCategories->value);
    }

    public function view(User $user, Category $category): bool
    {
        return $user->hasPermissionTo(Permission::ViewCategories->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreateCategories->value);
    }

    public function update(User $user, Category $category): bool
    {
        return $user->hasPermissionTo(Permission::EditCategories->value);
    }

    public function delete(User $user, Category $category): bool
    {
        if ($category->posts()->exists()) return false;
        return $user->hasPermissionTo(Permission::DeleteCategories->value);
    }
}
