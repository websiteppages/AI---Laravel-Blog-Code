<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Models\PostLike;
use App\Models\User;
use App\Notifications\PostLiked;

class PostLikeService
{
    public function toggle(Post $post, User $user): array
    {
        $existing = PostLike::where('user_id', $user->id)
                            ->where('post_id', $post->id)
                            ->first();

        if ($existing) {
            // Unlike
            $existing->delete();
            $post->decrement('likes_count');

            return [
                'liked'       => false,
                'likes_count' => max(0, $post->fresh()->likes_count),
            ];
        }

        // Like
        PostLike::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
        $post->increment('likes_count');

        // Notify author (not self-like)
        if ($post->user_id !== $user->id) {
            $post->author->notify(new PostLiked($user, $post));
        }

        return [
            'liked'       => true,
            'likes_count' => $post->fresh()->likes_count,
        ];
    }
}
