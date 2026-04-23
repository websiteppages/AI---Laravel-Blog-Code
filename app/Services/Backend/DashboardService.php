<?php

namespace App\Services\Backend;

use App\Enums\PostStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getDashboardData(): array
    {
        return [
            'stats'          => $this->getStats(),
            'topPosts'       => $this->getTopPosts(),
            'recentPosts'    => $this->getRecentPosts(),
            'recentComments' => $this->getRecentComments(),
            'chartData'      => $this->getChartData(),
            'categoryStats'  => $this->getCategoryStats(),
            'quickStats'     => $this->getQuickStats(),
        ];
    }

    // ── Main stat cards ────────────────────────────────────
    protected function getStats(): array
    {
        return Cache::remember('admin.dashboard.stats', now()->addMinutes(10), function () {
            $totalViews     = Post::sum('views_count');
            $lastMonthViews = Post::where(
                'published_at', '>=', now()->subMonth()
            )->sum('views_count');

            $totalUsers     = User::count();
            $newUsersMonth  = User::where(
                'created_at', '>=', now()->subMonth()
            )->count();

            $published      = Post::where('status', PostStatus::Published)->count();
            $publishedWeek  = Post::where('status', PostStatus::Published)
                                  ->where('published_at', '>=', now()->subWeek())
                                  ->count();

            $totalLikes     = Post::sum('likes_count');
            //$pendingComments= Comment::where('is_approved', false)->count();

            return [
                'total_views'       => $totalViews,
                'views_growth'      => $this->growthPercent($totalViews, $lastMonthViews),
                'published'         => $published,
                'published_week'    => $publishedWeek,
                'total_users'       => $totalUsers,
                'new_users_month'   => $newUsersMonth,
                'total_likes'       => $totalLikes,
                'pending_comments'  => '$pendingComments',
                'draft_count'       => Post::where('status', PostStatus::Draft)->count(),
                'scheduled_count'   => Post::where('status', PostStatus::Scheduled)->count(),
            ];
        });
    }

    // ── Top 5 posts by views ───────────────────────────────
    protected function getTopPosts(int $limit = 5)
    {
        return Post::with(['category:id,name,color', 'user:id,name,avatar'])
            ->where('status', PostStatus::Published)
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get([
                'id', 'title', 'slug',
                'views_count', 'likes_count',
                'reading_time', 'category_id',
                'user_id', 'published_at',
            ]);
    }

    // ── Recent 5 posts ─────────────────────────────────────
    protected function getRecentPosts(int $limit = 5)
    {
        return Post::with(['category:id,name,color', 'user:id,name,avatar'])
            ->latest()
            ->limit($limit)
            ->get([
                'id', 'title', 'slug', 'status',
                'views_count', 'category_id',
                'user_id', 'created_at', 'published_at',
            ]);
    }

    // ── Recent 5 comments ──────────────────────────────────
    protected function getRecentComments(int $limit = 5)
    {
        // return Comment::with([
        //     'user:id,name,avatar',
        //     'post:id,title,slug',
        // ])
        // ->latest()
        // ->limit($limit)
        // ->get();
    }

    // ── Last 30 days — daily views chart ──────────────────
    protected function getChartData(): array
    {
        return Cache::remember('admin.chart.data', now()->addMinutes(30), function () {
            return collect(range(29, 0))->map(function ($daysAgo) {
                $date = now()->subDays($daysAgo)->toDateString();

                $views = Post::whereDate('updated_at', $date)
                             ->sum('views_count');

                return [
                    'date'  => $date,
                    'label' => now()->subDays($daysAgo)->format('d M'),
                    'day'   => now()->subDays($daysAgo)->format('D'),
                    'views' => $views,
                ];
            })->toArray();
        });
    }

    // ── Posts count per category ───────────────────────────
    protected function getCategoryStats()
    {
        return \App\Models\Category::withCount([
            'posts',
            'posts as published_count' => fn($q) =>
                $q->where('status', PostStatus::Published),
        ])
        ->whereNull('parent_id')
        ->orderByDesc('published_count')
        ->limit(6)
        ->get(['id', 'name', 'color']);
    }

    // ── Mini quick stats ───────────────────────────────────
    protected function getQuickStats(): array
    {
        return [
            'total_tags'         => Tag::count(),
            'featured_posts'     => Post::where('is_featured', true)->count(),
            'total_posts'        => Post::count(),
            'avg_reading_time'   => round(Post::where('status', PostStatus::Published)
                                        ->avg('reading_time') ?? 0, 1),
            'total_views'        => Post::sum('views_count'),
            'total_likes'        => Post::sum('likes_count'),
        ];
    }

    // ── Growth percentage helper ───────────────────────────
    protected function growthPercent(int|float $total, int|float $recent): string
    {
        if ($total <= 0) return '0%';
        $old = $total - $recent;
        if ($old <= 0) return '+100%';
        $pct = round((($recent - $old) / $old) * 100, 1);
        return ($pct >= 0 ? '+' : '') . $pct . '%';
    }
}
