<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostCommented extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly User    $commenter,
        public readonly Post    $post,
        public readonly Comment $comment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'             => 'post_commented',
            'icon'             => '💬',
            'title'            => "{$this->commenter->name} commented on your post",
            'message'          => "\"{$this->comment->body}\"",
            'commenter_id'     => $this->commenter->id,
            'commenter_name'   => $this->commenter->name,
            'commenter_avatar' => $this->commenter->avatar_url,
            'post_id'          => $this->post->id,
            'post_slug'        => $this->post->slug,
            'post_title'       => $this->post->title,
            'comment_id'       => $this->comment->id,
            'url'              => route('posts.show', $this->post->slug)
                                  . '#comment-' . $this->comment->id,
        ];
    }
}
