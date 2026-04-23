<?php

// app/Services/Frontend/CommentService.php

namespace App\Services\Frontend;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostCommented;

class CommentService
{
    public function create(Post $post, User $commenter, string $body): Comment
    {
        $comment = $post->comments()->create([
            'user_id'     => $commenter->id,
            'body'        => $body,
            'is_approved' => true,
        ]);

        // ── Notification trigger ───────────────────────────
        // Self-comment notification வேண்டாம்
        if ($post->user_id !== $commenter->id) {
            $post->author->notify(
                new PostCommented($commenter, $post, $comment)
            );
        }

        return $comment->load('user');
    }
}
