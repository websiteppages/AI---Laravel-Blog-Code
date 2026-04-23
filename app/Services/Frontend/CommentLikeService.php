<?php

namespace App\Services\Frontend;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\User;

class CommentLikeService
{
    /**
     * Toggle like or dislike on a comment.
     * type: 'like' | 'dislike'
     */
    public function toggle(Comment $comment, User $user, string $type = 'like'): array
    {
        $type = in_array($type, ['like', 'dislike']) ? $type : 'like';

        $existing = CommentLike::where('user_id',   $user->id)
                               ->where('comment_id', $comment->id)
                               ->first();

        if ($existing) {
            if ($existing->type === $type) {
                // Same reaction → remove (toggle off)
                $existing->delete();

                return [
                    'action'        => 'removed',
                    'type'          => $type,
                    'likes_count'   => $comment->fresh()->likes_count,
                    'dislikes_count'=> $comment->fresh()->dislikes_count,
                    'user_reaction' => null,
                ];
            }

            // Different reaction → switch
            $existing->update(['type' => $type]);

            return [
                'action'        => 'switched',
                'type'          => $type,
                'likes_count'   => $comment->fresh()->likes_count,
                'dislikes_count'=> $comment->fresh()->dislikes_count,
                'user_reaction' => $type,
            ];
        }

        // New reaction
        CommentLike::create([
            'user_id'    => $user->id,
            'comment_id' => $comment->id,
            'type'       => $type,
        ]);

        return [
            'action'        => 'added',
            'type'          => $type,
            'likes_count'   => $comment->fresh()->likes_count,
            'dislikes_count'=> $comment->fresh()->dislikes_count,
            'user_reaction' => $type,
        ];
    }
}
