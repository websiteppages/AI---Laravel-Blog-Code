<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostLike;
use App\Notifications\PostLiked;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostLikeController extends Controller
{
    public function toggle(Request $request, Post $post): JsonResponse
    {
        // Auth check
        if (!auth()->check()) {
            return response()->json([
                'error'    => 'unauthenticated',
                'redirect' => route('login'),
            ], 401);
        }

        $user     = auth()->user();
        $existing = PostLike::where('user_id', $user->id)
                            ->where('post_id', $post->id)
                            ->first();

        if ($existing) {
            // Unlike
            $existing->delete();
            $post->decrement('likes_count');
            $liked = false;
        } else {
            // Like
            PostLike::create([
                'user_id' => $user->id,
                'post_id' => $post->id,
            ]);
            $post->increment('likes_count');
            $liked = true;

            // Notification — self-like தவிர்க்கவும்
            if ($post->user_id !== $user->id && $post->author) {
                try {
                    $post->author->notify(new PostLiked($user, $post));
                } catch (\Exception $e) {
                    // Notification fail ஆனாலும் like work ஆகும்
                    logger()->error('PostLiked notification failed: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'liked'       => $liked,
            'likes_count' => $post->fresh()->likes_count,
            'message'     => $liked ? 'Post liked!' : 'Like removed.',
        ]);
    }
}
