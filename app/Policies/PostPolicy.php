<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    // Owner → bypass everything
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('owner')) return true;
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission([
            Permission::ViewPosts->value,
            Permission::CreatePosts->value,
            Permission::EditPosts->value,
        ]);
    }

    public function view(User $user, Post $post): bool
    {
        // Published → anyone can view
        if ($post->isPublished()) return true;
        // Draft/scheduled → own post or admin/editor
        return $post->user_id === $user->id
            || $user->hasPermissionTo(Permission::EditAnyPost->value);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(Permission::CreatePosts->value);
    }

    /**
     * Edit rule:
     * - Own post + has 'edit posts' permission → YES
     * - Other's post + has 'edit any post' permission → YES
     * - Otherwise → NO
     */
    public function update(User $user, Post $post): bool
    {
        // Own post
        if ($post->user_id === $user->id) {
            return $user->hasPermissionTo(Permission::EditPosts->value);
        }

        // Other user's post — needs elevated permission
        return $user->hasPermissionTo(Permission::EditAnyPost->value);
    }

    /**
     * Delete rule:
     * - Own post + has 'delete posts' → YES
     * - Other's post + has 'delete any post' → YES
     */
    public function delete(User $user, Post $post): bool
    {
        if ($post->user_id === $user->id) {
            return $user->hasPermissionTo(Permission::DeletePosts->value);
        }
        return $user->hasPermissionTo(Permission::DeleteAnyPost->value);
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
        return $user->hasAnyRole(['owner', 'admin']);
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $user->hasRole('owner');
    }
}
