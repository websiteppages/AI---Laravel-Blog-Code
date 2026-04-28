<?php

namespace App\Observers;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;

class PostObserver
{
    private function bustCaches(Post $post): void
    {
        // Bust all post-related caches
        Cache::forget("posts:related:{$post->id}");
        Cache::forget('posts:featured:3');
        Cache::forget('posts:top_views:10');
        Cache::forget('posts:top_likes:10');
        Cache::forget('dashboard:stats');
        Cache::forget('dashboard:quick_stats');
        Cache::forget('dashboard:category_stats');
        Cache::forget('analytics:status_breakdown');
        Cache::forget('analytics:category_stats');

        // Forget all analytics period caches
        foreach ([7, 30, 90] as $days) {
            Cache::forget("analytics:overview:{$days}");
            Cache::forget("analytics:daily_views:{$days}");
            Cache::forget("dashboard:chart_data:{$days}");
            Cache::forget("analytics:top_posts_views:10");
            Cache::forget("analytics:top_posts_likes:10");
        }
    }

    public function created(Post $post): void
    {
        // Auto-calculate reading time
        if (empty($post->reading_time) && !empty($post->content)) {
            $words = str_word_count(strip_tags($post->content));
            $post->updateQuietly(['reading_time' => max(1, (int) ceil($words / 200))]);
        }
        $this->bustCaches($post);
    }

    public function updated(Post $post): void
    {
        $this->bustCaches($post);
    }

    public function deleted(Post $post): void
    {
        $this->bustCaches($post);
    }
}
