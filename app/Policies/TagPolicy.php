<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Tag;
use App\Models\User;

class TagPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('owner')) return true;
        return null;
    }

    // ✅ 'view tags' — enum-ல் உள்ளது
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(Permission::ViewTags->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreateTags->value);
    }

    public function delete(User $user, Tag $tag): bool
    {
        return $user->hasPermissionTo(Permission::DeleteTags->value);
    }
}
