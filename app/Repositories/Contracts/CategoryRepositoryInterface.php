<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    // All top-level categories (parent_id = null)
    public function topLevel(): Collection;

    // All categories flat list
    public function all(): Collection;

    // With published post count — filter pills-க்கு
    public function allWithPostCount(): Collection;

    public function paginated(int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Category;
    public function findBySlug(string $slug): ?Category;

    // Children of a parent
    public function childrenOf(int $parentId): Collection;

    public function create(array $data): Category;
    public function update(Category $category, array $data): Category;
    public function delete(Category $category): bool;
}
