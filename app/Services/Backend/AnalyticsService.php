<?php

namespace App\Services\Backend;

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReport;
use App\Models\User;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function __construct(
        protected PostRepositoryInterface     $postRepository,
        protected CategoryRepositoryInterface $categoryRepository,
        protected UserRepositoryInterface     $userRepository,
        protected TagRepositoryInterface      $tagRepository,
    ) {}

    public function getOverviewStats(): array
    {
        return [
            'total_views'      => (int) Post::sum('views_count'),
            'total_likes'      => (int) Post::sum('likes_count'),
            'total_posts'      => Post::count(),
            'published'        => Post::where('status', 'published')->count(),
            'draft'            => Post::where('status', 'draft')->count(),
            'total_users'      => User::count(),
            'total_comments'   => Comment::where('is_approved', true)->count(),
            'pending_comments' => Comment::where('is_approved', false)->count(),
            'pending_reports'  => PostReport::where('status', 'pending')->count(),
        ];
    }

    public function getTopPostsByViews(int $limit = 10)
    {
        return $this->postRepository->getTopByViews($limit);
    }

    public function getTopPostsByLikes(int $limit = 10)
    {
        return $this->postRepository->getTopByLikes($limit);
    }

    public function getCategoryStats()
    {
        return $this->categoryRepository->withPostCounts();
    }

    public function getTopAuthors(int $limit = 8)
    {
        return $this->userRepository->getTopAuthors($limit);
    }

    public function getTagStats(int $limit = 15)
    {
        return $this->tagRepository->popular($limit);
    }

    public function getDailyViews(): array
    {
        // Real data from DB — group views by date
        // For production, use a separate page_views table
        // For now, generate based on published_at
        return collect(range(29, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);

            $views = Post::where('status', 'published')
                ->whereDate('published_at', '<=', $date)
                ->sum('views_count');

            return [
                'date'  => $date->format('M j'),
                'views' => min($views, 9999),
            ];
        })->toArray();
    }

    public function getMonthlyPosts(): array
    {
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
    }

    public function getPostsByStatus(): array
    {
        return Post::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getNewUsersPerMonth(): array
    {
        return User::selectRaw(
            'MONTH(created_at) as month,
             YEAR(created_at)  as year,
             COUNT(*)          as count'
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupByRaw('YEAR(created_at), MONTH(created_at)')
        ->orderByRaw('YEAR(created_at), MONTH(created_at)')
        ->get()
        ->toArray();
    }
}
