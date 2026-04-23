<?php

namespace App\Repositories\Eloquent;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Repositories\Contracts\HomeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeRepository implements HomeRepositoryInterface
{
    public function __construct(
        protected Post     $post,
        protected Category $category,
    ) {}

    // ── Featured Posts ─────────────────────────────────────
    // is_featured = true AND published
    // Hero section-க்கு
    public function getFeaturedPosts(int $limit = 3): Collection
    {
        return $this->post
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
                'tags:id,name,slug',
            ])
            ->published()
            ->featured()                    // is_featured = true
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get();
    }

    // ── Latest Posts ───────────────────────────────────────
    // Main post grid — paginated
    // Index: [status, published_at] use ஆகும்
    public function getLatestPosts(int $perPage = 9): LengthAwarePaginator
    {
        return $this->post
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->published()
            ->orderByDesc('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    // ── Posts By Category ──────────────────────────────────
    // Filter pill click
    // Index: [category_id, status] use ஆகும்
    public function getPostsByCategory(int $categoryId, int $perPage = 9): LengthAwarePaginator
    {
        return $this->post
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->published()
            ->byCategory($categoryId)       // index(category_id) use
            ->orderByDesc('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    // ── Full-Text Search ───────────────────────────────────
    // Schema: FULLTEXT(title, content)
    // MySQL FULLTEXT → LIKE '%term%' search-ஐ விட மிகவும் fast
    public function searchPosts(string $term, int $perPage = 9): LengthAwarePaginator
    {
        return $this->post
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
            ])
            ->published()
            // scopeSearch() → whereFullText(['title','content'], $term)
            ->search($term)
            ->orderByDesc('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    // ── Popular Posts ──────────────────────────────────────
    // Sidebar trending section
    // views_count DESC
    public function getPopularPosts(int $limit = 5): Collection
    {
        return $this->post
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
            ])
            ->published()
            ->orderByDesc('views_count')
            ->limit($limit)
            // Only needed columns → memory optimize
            ->get([
                'id', 'title', 'slug', 'cover_image',
                'views_count', 'likes_count', 'reading_time',
                'published_at', 'user_id', 'category_id',
            ]);
    }

    // ── Categories With Post Count ─────────────────────────
    // Filter pills-க்கு
    // publishedPosts() relation → count
    public function getCategoriesWithCount(): Collection
    {
        return $this->category
            ->withCount([
                // Only count published posts
                'posts as published_posts_count' => function ($query) {
                    $query->where('status', PostStatus::Published->value)
                          ->whereNotNull('published_at')
                          ->where('published_at', '<=', now());
                },
            ])
            ->whereNull('parent_id')        // top-level categories only
            ->having('published_posts_count', '>', 0)  // empty category hide
            ->orderByDesc('published_posts_count')
            ->get(['id', 'name', 'slug', 'color']);
    }
}
