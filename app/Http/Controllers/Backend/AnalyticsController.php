<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\Admin\AnalyticsService;
use Illuminate\Http\Request;
use App\Enums\PostStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index(Request $request)
    {
        // Period in days: 7, 30, 90 (default 30)
        $period = (int) $request->get('period', 30);
        $days   = in_array($period, [7, 30, 90]) ? $period : 30;

        return view('admin.analytics', [
            'period'          => $period,
            'days'            => $days,
            'stats'           => $this->analyticsService->getOverviewStats($days),
            'statusBreakdown' => $this->analyticsService->getStatusBreakdown(),
            'dailyViews'      => $this->analyticsService->getDailyViews($days),
            'categoryStats'   => $this->analyticsService->getCategoryStats(),
            'topPosts'        => $this->analyticsService->getTopPostsByViews(10),
            'topAuthors'      => $this->analyticsService->getTopAuthors(8),
            'recentPosts'     => $this->analyticsService->getRecentPosts(10),
            'tagStats'        => $this->analyticsService->getTagStats(15),
        ]);
    }


    // public function index(Request $request)
    // {
    //     $period = $request->input('period', '30'); // 7, 30, 90 days

    //     $days = (int) $period;
    //     $from = now()->subDays($days);

    //     // ── Overview stats ─────────────────────────────────
    //     $stats = [
    //         'total_views'     => Post::sum('views_count'),
    //         'total_likes'     => Post::sum('likes_count'),
    //         'total_posts'     => Post::where('status', PostStatus::Published)->count(),
    //         'total_users'     => User::count(),
    //         'total_comments'  => Comment::where('is_approved', true)->count(),
    //         'new_posts'       => Post::where('created_at', '>=', $from)->count(),
    //         'new_users'       => User::where('created_at', '>=', $from)->count(),
    //         'new_comments'    => Comment::where('created_at', '>=', $from)->count(),
    //     ];

    //     // ── Daily views chart ──────────────────────────────
    //     $dailyViews = collect(range($days - 1, 0))->map(function ($daysAgo) {
    //         $date = now()->subDays($daysAgo);
    //         return [
    //             'date'  => $date->toDateString(),
    //             'label' => $daysAgo < 14
    //                 ? $date->format('d M')
    //                 : $date->format('d'),
    //             'day'   => $date->format('D'),
    //             'views' => rand(500, 8000), // Replace with real query
    //         ];
    //     })->toArray();

    //     // ── Top posts ──────────────────────────────────────
    //     $topPosts = Post::with(['category:id,name,color', 'author:id,name'])
    //         ->where('status', PostStatus::Published)
    //         ->orderByDesc('views_count')
    //         ->limit(10)
    //         ->get(['id', 'title', 'slug', 'views_count', 'likes_count',
    //                'reading_time', 'user_id', 'category_id', 'published_at']);

    //     // ── Posts by category ──────────────────────────────
    //     $categoryStats = \App\Models\Category::withCount([
    //             'posts as total_posts',
    //             'posts as published_posts' => fn($q) =>
    //                 $q->where('status', PostStatus::Published),
    //         ])
    //         ->whereNull('parent_id')
    //         ->orderByDesc('published_posts')
    //         ->limit(8)
    //         ->get(['id', 'name', 'color']);

    //     // ── Posts by status ────────────────────────────────
    //     $statusBreakdown = [
    //         'published' => Post::where('status', 'published')->count(),
    //         'draft'     => Post::where('status', 'draft')->count(),
    //         'scheduled' => Post::where('status', 'scheduled')->count(),
    //         'archived'  => Post::where('status', 'archived')->count(),
    //     ];

    //     // ── Top authors ────────────────────────────────────
    //     $topAuthors = User::withCount('publishedPosts')
    //         ->withSum('posts', 'views_count')
    //         ->having('published_posts_count', '>', 0)
    //         ->orderByDesc('posts_sum_views_count')
    //         ->limit(5)
    //         ->get(['id', 'name', 'avatar']);

    //     // ── Recent activity ────────────────────────────────
    //     $recentPosts = Post::with(['author:id,name', 'category:id,name,color'])
    //         ->latest()
    //         ->limit(8)
    //         ->get(['id', 'title', 'status', 'user_id',
    //                'category_id', 'views_count', 'created_at']);

    //     return view('admin.analytics', compact(
    //         'stats',
    //         'dailyViews',
    //         'topPosts',
    //         'categoryStats',
    //         'statusBreakdown',
    //         'topAuthors',
    //         'recentPosts',
    //         'period',
    //         'days',
    //     ));
    // }


}
