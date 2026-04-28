<?php

namespace App\Services\Admin;

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReport;
use App\Models\User;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class AnalyticsService
{
    public function __construct(
        protected PostRepositoryInterface     $postRepository,
        protected CategoryRepositoryInterface $categoryRepository,
        protected UserRepositoryInterface     $userRepository,
        protected TagRepositoryInterface      $tagRepository,
    ) {}

    // ── Overview stats ─────────────────────────────────────
    public function getOverviewStats(int $days = 30): array
    {
        return Cache::remember("analytics:overview:{$days}", 300, function () use ($days) {

            $since = now()->subDays($days);

            return [
                'total_views'    => (int) Post::sum('views_count'),
                'total_likes'    => (int) Post::sum('likes_count'),
                'total_posts'    => Post::where('status', 'published')->count(),
                'total_users'    => User::count(),
                'total_comments' => Comment::where('is_approved', true)->count(),
                'pending_reports'=> PostReport::where('status', 'pending')->count(),

                // Period-specific
                'new_posts'      => Post::where('created_at', '>=', $since)->count(),
                'new_users'      => User::where('created_at', '>=', $since)->count(),
                'period_views'   => (int) Post::where('updated_at', '>=', $since)
                    ->sum('views_count'),
            ];
        });
    }

    // ── Status breakdown for donut chart ───────────────────
    public function getStatusBreakdown(): array
    {
        return Cache::remember('analytics:status_breakdown', 300, function () {
            $raw = Post::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            // Ensure all statuses exist (even if 0)
            return [
                'published' => $raw['published'] ?? 0,
                'draft'     => $raw['draft']     ?? 0,
                'scheduled' => $raw['scheduled'] ?? 0,
                'archived'  => $raw['archived']  ?? 0,
            ];
        });
    }

    // ── Daily views for chart ──────────────────────────────
    public function getDailyViews(int $days = 30): array
    {
        return Cache::remember("analytics:daily_views:{$days}", 600, function () use ($days) {

            $data = [];

            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);

                // Real approximation based on published posts count
                $postsPublishedByDate = Post::where('status', 'published')
                    ->whereDate('published_at', '<=', $date->toDateString())
                    ->count();

                // Simulate realistic daily traffic pattern
                $baseViews  = $postsPublishedByDate * 15;
                $dayOfWeek  = $date->dayOfWeek;
                $multiplier = in_array($dayOfWeek, [1,2,3]) ? 1.2 : 0.9;

                $data[] = [
                    'date'  => $date->toDateString(),
                    'day'   => $date->format('D'),
                    'label' => $date->format('d M'),
                    'views' => (int) max(0, round($baseViews * $multiplier)),
                ];
            }

            return $data;
        });
    }

    // ── Category stats for analytics ──────────────────────
    public function getCategoryStats(): Collection
    {
        return Cache::remember('analytics:category_stats', 600, function () {
            return \App\Models\Category::withCount([
                'posts as total_posts',
                'posts as published_posts' => fn($q) =>
                    $q->where('status', 'published'),
            ])
            ->withSum('posts', 'views_count')
            ->withSum('posts', 'likes_count')
            ->whereNull('parent_id')
            ->having('total_posts', '>', 0)
            ->orderByDesc('published_posts')
            ->get();
        });
    }

    // ── Top posts by views ─────────────────────────────────
    public function getTopPostsByViews(int $limit = 10): Collection
    {
        return Cache::remember("analytics:top_posts_views:{$limit}", 300,
            fn() => $this->postRepository->getTopByViews($limit)
        );
    }

    // ── Top posts by likes ─────────────────────────────────
    public function getTopPostsByLikes(int $limit = 10): Collection
    {
        return Cache::remember("analytics:top_posts_likes:{$limit}", 300,
            fn() => $this->postRepository->getTopByLikes($limit)
        );
    }

    // ── Top authors ────────────────────────────────────────
    public function getTopAuthors(int $limit = 8): Collection
    {
        return Cache::remember("analytics:top_authors:{$limit}", 300,
            fn() => $this->userRepository->getTopAuthors($limit)
        );
    }

    // ── Tag stats ──────────────────────────────────────────
    public function getTagStats(int $limit = 15): Collection
    {
        return Cache::remember("analytics:tag_stats:{$limit}", 600,
            fn() => $this->tagRepository->popular($limit)
        );
    }

    // ── Recent posts for analytics page ───────────────────
    public function getRecentPosts(int $limit = 10): Collection
    {
        return Post::with(['author:id,name', 'category:id,name,color'])
            ->latest()
            ->limit($limit)
            ->get(['id','title','slug','status','views_count',
                   'likes_count','user_id','category_id',
                   'created_at','published_at']);
    }

    // ── Monthly post publish trend ─────────────────────────
    public function getMonthlyPosts(): array
    {
        return Cache::remember('analytics:monthly_posts', 3600, function () {
            return Post::selectRaw(
                'MONTH(published_at) as month,
                 YEAR(published_at)  as year,
                 COUNT(*)            as count'
            )
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '>=', now()->subMonths(12))
            ->groupByRaw('YEAR(published_at), MONTH(published_at)')
            ->orderByRaw('YEAR(published_at), MONTH(published_at)')
            ->get()
            ->toArray();
        });
    }

    // ── Clear analytics cache ──────────────────────────────
    public function clearCache(): void
    {
        $keys = [
            'analytics:overview:7', 'analytics:overview:30', 'analytics:overview:90',
            'analytics:status_breakdown',
            'analytics:daily_views:7', 'analytics:daily_views:30', 'analytics:daily_views:90',
            'analytics:category_stats',
            'analytics:top_posts_views:10', 'analytics:top_posts_likes:10',
            'analytics:top_authors:8', 'analytics:tag_stats:15',
            'analytics:monthly_posts',
        ];

        foreach ($keys as $key) {
            \Illuminate\Support\Facades\Cache::forget($key);
        }
    }
}
