<?php

namespace App\Repositories\Contracts;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostRepositoryInterface
{
    // Admin listing — all posts with filters
    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    // Frontend — published only
    public function published(int $perPage = 12): LengthAwarePaginator;

    // Featured posts (is_featured = true)
    public function featured(int $limit = 3): Collection;

    public function findById(int $id): ?Post;
    public function findBySlug(string $slug): ?Post;

    public function create(array $data): Post;
    public function update(Post $post, array $data): Post;
    public function delete(Post $post): bool;

    // post_tag pivot sync
    public function syncTags(Post $post, array $tagIds): void;

    // views_count atomic increment
    public function incrementViews(Post $post): void;

    // Category-based related posts
    public function related(Post $post, int $limit = 3): Collection;

    // Most viewed
    public function popular(int $limit = 5): Collection;
}
