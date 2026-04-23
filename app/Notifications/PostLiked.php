<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PostLiked extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly User $liker,
        public readonly Post $post
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'         => 'post_liked',
            'icon'         => '❤️',
            'title'        => "{$this->liker->name} liked your post",
            'message'      => "\"{$this->post->title}\"",
            'liker_id'     => $this->liker->id,
            'liker_name'   => $this->liker->name,
            'liker_avatar' => $this->liker->avatar_url,
            'post_id'      => $this->post->id,
            'post_slug'    => $this->post->slug,
            'post_title'   => $this->post->title,
            'url'          => route('posts.show', $this->post->slug),
        ];
    }
}
