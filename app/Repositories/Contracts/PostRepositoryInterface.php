<?php

namespace App\Repositories\Contracts;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id): ?Post;
    public function findBySlug(string $slug): ?Post;
    public function create(array $data): Post;
    public function update(Post $post, array $data): Post;
    public function delete(Post $post): bool;
    public function syncTags(Post $post, array $tagIds): void;
    public function getFeatured(int $limit = 3): Collection;
    public function getPublished(array $filters = [], int $perPage = 9): LengthAwarePaginator;
    public function getRelated(Post $post, int $limit = 3): Collection;
    public function incrementViews(Post $post): void;
    public function getTopByViews(int $limit = 10): Collection;
    public function getTopByLikes(int $limit = 10): Collection;
}
