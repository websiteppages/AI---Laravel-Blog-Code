<?php

namespace App\Repositories\Eloquent;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository implements PostRepositoryInterface
{
    public function __construct(protected Post $model) {}

    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model
            ->with([
                'author:id,name,avatar',      // user_id → author alias
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->latest();

        // Admin filters
        if (!empty($filters['search'])) {
            $query->whereFullText(['title', 'content'], $filters['search']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['category_id'])) {
            // composite index (category_id, status) use ஆகும்
            $query->byCategory((int) $filters['category_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->byUser((int) $filters['user_id']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', (bool) $filters['is_featured']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function published(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->with([
                'author:id,name,avatar',
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->published()  // scopePublished() → status + published_at index
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function featured(int $limit = 3): Collection
    {
        return $this->model
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->published()
            ->featured()   // scopeFeatured() → is_featured = true
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get();
    }

    public function findById(int $id): ?Post
    {
        return $this->model
            ->with([
                'author:id,name,avatar,bio',
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->find($id);
    }

    public function findBySlug(string $slug): ?Post
    {
        // slug column-ல் unique index → fast lookup
        return $this->model
            ->with([
                'author:id,name,avatar,bio',
                'category:id,name,slug,color',
                'tags:id,name,slug,color',
            ])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function create(array $data): Post
    {
        return $this->model->create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);
        return $post->fresh(['author', 'category', 'tags']);
    }

    public function delete(Post $post): bool
    {
        // SoftDelete → deleted_at set ஆகும், DB-ல் இருக்கும்
        return (bool) $post->delete();
    }

    public function syncTags(Post $post, array $tagIds): void
    {
        // post_tag pivot → old tags remove, new tags add
        $post->tags()->sync($tagIds);
    }

    public function incrementViews(Post $post): void
    {
        // Atomic DB increment → race condition safe
        $post->increment('views_count');
    }

    public function related(Post $post, int $limit = 3): Collection
    {
        // composite index (category_id, status) → fast
        return $this->model
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->published()
            ->byCategory($post->category_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get();
    }

    public function popular(int $limit = 5): Collection
    {
        return $this->model
            ->with(['author:id,name,avatar', 'category:id,name,slug'])
            ->published()
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get(['id', 'title', 'slug', 'cover_image', 'views_count',
                   'published_at', 'user_id', 'category_id', 'reading_time']);
    }
}
