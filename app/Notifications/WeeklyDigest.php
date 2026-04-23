<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class WeeklyDigest extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Collection $topPosts,
        public readonly int        $totalViews,
        public readonly int        $newFollowers
    ) {}

    // Weekly digest → only mail
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('📊 Your Inkwell weekly digest')
            ->greeting("Hi {$notifiable->name}!")
            ->line("Here's your activity from this week:")
            ->line("**{$this->totalViews}** total views")
            ->line("**{$this->newFollowers}** new followers");

        if ($this->topPosts->isNotEmpty()) {
            $mail->line('**Top performing posts this week:**');
            foreach ($this->topPosts as $post) {
                $mail->line("• {$post->title} — {$post->views_count} views");
            }
        }

        return $mail
            ->action('View Dashboard', route('admin.dashboard'))
            ->salutation("Keep writing! — The Inkwell Team");
    }
}
