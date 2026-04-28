<?php

namespace App\Repositories\Contracts;

use App\Models\PostLike;

interface PostLikeRepositoryInterface
{
    public function findByUserAndPost(int $userId, int $postId): ?PostLike;
    public function create(int $userId, int $postId): PostLike;
    public function delete(PostLike $like): bool;
    public function existsForUser(int $userId, int $postId): bool;
}
