<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\BookmarkRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class BookmarkService
{
    public function __construct(
        protected BookmarkRepositoryInterface $bookmarkRepository
    ) {}

    public function toggle(Post $post, User $user): array
    {
        $existing = $this->bookmarkRepository->findByUserAndPost(
            $user->id, $post->id
        );

        if ($existing) {
            $this->bookmarkRepository->delete($existing);
            return [
                'bookmarked' => false,
                'message'    => 'Removed from reading list.',
            ];
        }

        $this->bookmarkRepository->create($user->id, $post->id);
        return [
            'bookmarked' => true,
            'message'    => 'Saved to reading list.',
        ];
    }

    public function getUserBookmarks(User $user, int $perPage = 12): LengthAwarePaginator
    {
        return $this->bookmarkRepository->getUserBookmarkedPosts(
            $user->id,
            $perPage
        );
    }

    public function isBookmarkedBy(Post $post, ?int $userId): bool
    {
        if (!$userId) return false;
        return $this->bookmarkRepository->existsForUser($userId, $post->id);
    }
}
