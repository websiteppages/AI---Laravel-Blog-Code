<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLiked;
use App\Repositories\Contracts\PostLikeRepositoryInterface;

class PostLikeService
{
    public function __construct(
        protected PostLikeRepositoryInterface $likeRepository
    ) {}

    public function toggle(Post $post, User $user): array
    {
        $existing = $this->likeRepository->findByUserAndPost(
            $user->id, $post->id
        );

        if ($existing) {
            $this->likeRepository->delete($existing);
            $post->decrement('likes_count');
            $liked = false;
        } else {
            $this->likeRepository->create($user->id, $post->id);
            $post->increment('likes_count');
            $liked = true;

            if ($post->user_id !== $user->id && $post->author) {
                try {
                    $post->author->notify(new PostLiked($user, $post));
                } catch (\Exception $e) {
                    logger()->error('PostLiked notification: ' . $e->getMessage());
                }
            }
        }

        return [
            'liked'       => $liked,
            'likes_count' => $post->fresh()->likes_count,
        ];
    }

    public function isLikedBy(Post $post, ?int $userId): bool
    {
        if (!$userId) return false;
        return $this->likeRepository->existsForUser($userId, $post->id);
    }
}
