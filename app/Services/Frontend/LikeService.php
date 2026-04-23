<?php

// app/Services/Frontend/LikeService.php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLiked;

class LikeService
{
    public function toggleLike(Post $post, User $liker): array
    {
        // Like table check (likes table create செய்யவும்)
        $alreadyLiked = $post->likes()->where('user_id', $liker->id)->exists();

        if ($alreadyLiked) {
            // Unlike
            $post->likes()->where('user_id', $liker->id)->delete();
            $post->decrement('likes_count');

            return [
                'liked'      => false,
                'likes_count'=> $post->fresh()->likes_count,
            ];
        }

        // Like
        $post->likes()->create(['user_id' => $liker->id]);
        $post->increment('likes_count');

        // ── Notification trigger ───────────────────────────
        // Self-like notification வேண்டாம்
        // Author ≠ Liker என்றால் மட்டும்
        if ($post->user_id !== $liker->id) {
            $post->author->notify(new PostLiked($liker, $post));
        }

        return [
            'liked'      => true,
            'likes_count'=> $post->fresh()->likes_count,
        ];
    }
}
