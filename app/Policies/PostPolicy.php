<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Owner role → எல்லாவற்றையும் செய்யலாம்
     * before() → true return செய்தால் மற்ற methods skip
     */
    public function before(User $user, string $ability): ?bool
    {
        // Enum use — string இல்லை
        if ($user->hasRole('owner')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        // ✅ Enum → string typo impossible
        return $user->hasPermissionTo(Permission::ViewPosts->value);
    }

    public function view(User $user, Post $post): bool
    {
        // Published → everyone see செய்யலாம்
        // Draft → own post மட்டும்
        if ($post->isPublished()) {
            return true;
        }

        return $post->user_id === $user->id
            || $user->hasPermissionTo(Permission::EditPosts->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreatePosts->value);
    }

    public function update(User $user, Post $post): bool
    {
        // Editor → any post edit செய்யலாம்
        if ($user->hasPermissionTo(Permission::EditPosts->value)
            && !$user->hasRole('author')) {
            return true;
        }

        // Author → own post மட்டும்
        return $post->user_id === $user->id
            && $user->hasPermissionTo(Permission::EditPosts->value);
    }

    public function delete(User $user, Post $post): bool
    {
        if ($user->hasPermissionTo(Permission::DeletePosts->value)
            && !$user->hasRole('author')) {
            return true;
        }

        return $post->user_id === $user->id
            && $user->hasPermissionTo(Permission::DeletePosts->value);
    }

    public function publish(User $user): bool
    {
        return $user->hasPermissionTo(Permission::PublishPosts->value);
    }

    public function feature(User $user): bool
    {
        return $user->hasPermissionTo(Permission::FeaturePosts->value);
    }

    public function restore(User $user, Post $post): bool
    {
        return $user->hasPermissionTo(Permission::DeletePosts->value);
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $user->hasRole(['owner', 'admin']);
    }
}
