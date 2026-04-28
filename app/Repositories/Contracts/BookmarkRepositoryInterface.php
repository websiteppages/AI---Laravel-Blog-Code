<?php

namespace App\Repositories\Contracts;

use App\Models\Bookmark;
use Illuminate\Pagination\LengthAwarePaginator;

interface BookmarkRepositoryInterface
{
    public function findByUserAndPost(int $userId, int $postId): ?Bookmark;
    public function create(int $userId, int $postId): Bookmark;
    public function delete(Bookmark $bookmark): bool;
    public function getUserBookmarkedPosts(int $userId, int $perPage = 12): LengthAwarePaginator;
    public function existsForUser(int $userId, int $postId): bool;
}
