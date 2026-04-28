<?php

namespace App\Repositories\Eloquent;

use App\Models\Bookmark;
use App\Models\Post;
use App\Repositories\Contracts\BookmarkRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class BookmarkRepository implements BookmarkRepositoryInterface
{
    public function findByUserAndPost(int $userId, int $postId): ?Bookmark
    {
        return Bookmark::where('user_id', $userId)
                       ->where('post_id', $postId)
                       ->first();
    }

    public function create(int $userId, int $postId): Bookmark
    {
        return Bookmark::create([
            'user_id' => $userId,
            'post_id' => $postId,
        ]);
    }

    public function delete(Bookmark $bookmark): bool
    {
        return (bool) $bookmark->delete();
    }

    public function getUserBookmarkedPosts(
        int $userId,
        int $perPage = 12
    ): LengthAwarePaginator {
        return Post::whereHas('bookmarks',
            fn($q) => $q->where('user_id', $userId)
        )
        ->with(['author:id,name,avatar', 'category:id,name,color'])
        ->published()
        ->latest()
        ->paginate($perPage);
    }

    public function existsForUser(int $userId, int $postId): bool
    {
        return Bookmark::where('user_id', $userId)
                       ->where('post_id', $postId)
                       ->exists();
    }
}
