<?php

// app/Observers/PostObserver.php

namespace App\Observers;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Notifications\PostPublished;
use Illuminate\Support\Facades\Cache;

class PostObserver
{
    public function creating(Post $post): void
    {
        if (empty($post->reading_time) && !empty($post->content)) {
            $post->reading_time = $post->calculateReadingTime();
        }

        if ($post->status === PostStatus::Published && is_null($post->published_at)) {
            $post->published_at = now();
        }
    }

    public function updated(Post $post): void
    {
        $this->clearCaches();

        // ── Draft → Published transition ─────────────────────
        // Status draft-இல் இருந்து published-க்கு மாறும்போது
        // author-க்கு notification அனுப்பவும்
        if (
            $post->wasChanged('status') &&
            $post->status === PostStatus::Published &&
            $post->getOriginal('status') !== PostStatus::Published->value
        ) {
            // Author-க்கு notification
            // ShouldQueue → background queue-ல் process ஆகும்
            $post->author->notify(new PostPublished($post));
        }
    }

    public function created(Post $post): void
    {
        $this->clearCaches();

        // Create ஆகும்போதே published status என்றால்
        if ($post->status === PostStatus::Published) {
            $post->author->notify(new PostPublished($post));
        }
    }

    public function deleted(Post $post): void
    {
        $this->clearCaches();
    }

    protected function clearCaches(): void
    {
        Cache::forget('home.featured');
        Cache::forget('home.popular');
        Cache::forget('home.categories');
        Cache::forget('admin.dashboard.stats');
    }
}
