<?php

namespace App\Repositories\Eloquent;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository implements PostRepositoryInterface
{
    public function paginate(
        array $filters = [],
        int   $perPage = 15
    ): LengthAwarePaginator {
        $query = Post::with([
            'author:id,name,avatar',
            'category:id,name,color',
        ])
        ->withCount('approvedComments')
        ->latest();

        // Search
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%");
            });
        }

        // Status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Category
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Restrict to specific user (authors)
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?Post
    {
        return Post::with(['author', 'category', 'tags'])->find($id);
    }

    public function findBySlug(string $slug): ?Post
    {
        return Post::with(['author', 'category', 'tags'])
                   ->where('slug', $slug)
                   ->first();
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);
        return $post->fresh(['author', 'category', 'tags']);
    }

    public function delete(Post $post): bool
    {
        return (bool) $post->delete();
    }

    public function syncTags(Post $post, array $tagIds): void
    {
        $post->tags()->sync($tagIds);
    }

    public function getFeatured(int $limit = 3): Collection
    {
        return Post::with(['author:id,name,avatar', 'category:id,name,color'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function getPublished(
        array $filters = [],
        int   $perPage = 9
    ): LengthAwarePaginator {
        $query = Post::with(['author:id,name,avatar', 'category:id,name,color'])
            ->withCount('approvedComments')
            ->published();

        // Category filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Tag filter
        if (!empty($filters['tag'])) {
            $query->whereHas('tags',
                fn($q) => $q->where('slug', $filters['tag']));
        }

        // Search
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%");
            });
        }

        // Sort order
        match($filters['sort'] ?? 'latest') {
            'oldest'  => $query->oldest('published_at'),
            'popular' => $query->orderByDesc('views_count'),
            'likes'   => $query->orderByDesc('likes_count'),
            default   => $query->latest('published_at'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function getRelated(Post $post, int $limit = 3): Collection
    {
        return Post::with(['author:id,name', 'category:id,name,color'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where(function ($q) use ($post) {
                $q->where('category_id', $post->category_id)
                  ->orWhereHas('tags', fn($tq) =>
                      $tq->whereIn('tags.id', $post->tags->pluck('id'))
                  );
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function incrementViews(Post $post): void
    {
        $post->increment('views_count');
    }

    public function getTopByViews(int $limit = 10): Collection
    {
        return Post::with(['category:id,name,color', 'author:id,name'])
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get(['id','title','slug','views_count','likes_count',
                   'reading_time','category_id','user_id','published_at']);
    }

    public function getTopByLikes(int $limit = 10): Collection
    {
        return Post::with(['category:id,name,color', 'author:id,name'])
            ->where('status', 'published')
            ->orderByDesc('likes_count')
            ->limit($limit)
            ->get(['id','title','slug','views_count','likes_count',
                   'reading_time','category_id','user_id','published_at']);
    }
}
