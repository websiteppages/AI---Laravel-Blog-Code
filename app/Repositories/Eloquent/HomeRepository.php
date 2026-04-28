<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Repositories\Contracts\HomeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeRepository implements HomeRepositoryInterface
{
    public function getFeaturedPosts(int $limit = 3): Collection
    {
        return Post::with(['author:id,name,avatar', 'category:id,name,color'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function getLatestPosts(
        int    $perPage = 9,
        string $sort    = 'latest'
    ): LengthAwarePaginator {
        $query = Post::with(['author:id,name,avatar', 'category:id,name,color'])
            ->withCount('approvedComments')
            ->published();

        match($sort) {
            'oldest'  => $query->oldest('published_at'),
            'popular' => $query->orderByDesc('views_count'),
            'likes'   => $query->orderByDesc('likes_count'),
            default   => $query->latest('published_at'),
        };

        return $query->paginate($perPage);
    }

    public function getCategoriesWithCount(int $limit = 8): Collection
    {
        return Category::withCount([
            'posts' => fn($q) => $q->where('status', 'published'),
        ])
        ->whereNull('parent_id')
        ->having('posts_count', '>', 0)
        ->orderByDesc('posts_count')
        ->limit($limit)
        ->get();
    }

    public function getPopularTags(int $limit = 15): Collection
    {
        return Tag::withCount('posts')
                  ->having('posts_count', '>', 0)
                  ->orderByDesc('posts_count')
                  ->limit($limit)
                  ->get();
    }
}
