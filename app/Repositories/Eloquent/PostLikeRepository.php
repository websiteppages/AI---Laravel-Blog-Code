<?php

namespace App\Repositories\Eloquent;

use App\Models\PostLike;
use App\Repositories\Contracts\PostLikeRepositoryInterface;

class PostLikeRepository implements PostLikeRepositoryInterface
{
    public function findByUserAndPost(int $userId, int $postId): ?PostLike
    {
        return PostLike::where('user_id', $userId)
                       ->where('post_id', $postId)
                       ->first();
    }

    public function create(int $userId, int $postId): PostLike
    {
        return PostLike::create([
            'user_id' => $userId,
            'post_id' => $postId,
        ]);
    }

    public function delete(PostLike $like): bool
    {
        return (bool) $like->delete();
    }

    public function existsForUser(int $userId, int $postId): bool
    {
        return PostLike::where('user_id', $userId)
                       ->where('post_id', $postId)
                       ->exists();
    }
}
