<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Post $post
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("🎉 Your post is live — {$this->post->title}")
            ->greeting("Hi {$notifiable->name}!")
            ->line("Your article has been published successfully.")
            ->line("**{$this->post->title}**")
            ->action('View Post', route('posts.show', $this->post->slug))
            ->line("Share it with your audience!");
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'       => 'post_published',
            'icon'       => '✨',
            'title'      => 'Your post is live!',
            'message'    => "\"{$this->post->title}\" has been published.",
            'post_id'    => $this->post->id,
            'post_slug'  => $this->post->slug,
            'post_title' => $this->post->title,
            'url'        => route('posts.show', $this->post->slug),
        ];
    }
}
