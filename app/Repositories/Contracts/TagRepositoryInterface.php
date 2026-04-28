<?php

namespace App\Repositories\Contracts;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TagRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 30): LengthAwarePaginator;
    public function findById(int $id): ?Tag;
    public function findBySlug(string $slug): ?Tag;
    public function create(array $data): Tag;
    public function delete(Tag $tag): bool;
    public function popular(int $limit = 15): Collection;
    public function withPostCounts(): Collection;
}
