<?php

namespace App\Services\Frontend;

use App\Models\Bookmark;
use App\Models\Post;
use App\Models\User;

class BookmarkService
{
    public function toggle(Post $post, User $user): array
    {
        $existing = Bookmark::where('user_id', $user->id)
                            ->where('post_id', $post->id)
                            ->first();

        if ($existing) {
            // Remove bookmark
            $existing->delete();
            return [
                'bookmarked' => false,
                'message'    => 'Removed from reading list.',
            ];
        }

        // Add bookmark
        Bookmark::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        return [
            'bookmarked' => true,
            'message'    => 'Saved to reading list.',
        ];
    }

    public function getUserBookmarks(User $user, int $perPage = 12)
    {
        return Post::whereHas('bookmarks', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->with(['author:id,name,avatar', 'category:id,name,color'])
        ->published()
        ->latest('bookmarks.created_at')
        ->paginate($perPage);
    }
}
