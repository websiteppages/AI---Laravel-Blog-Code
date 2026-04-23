<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(protected Category $model) {}

    public function topLevel(): Collection
    {
        return $this->model
            ->whereNull('parent_id')
            ->with('children')              // eager load sub-categories
            ->orderBy('name')
            ->get();
    }

    public function all(): Collection
    {
        return $this->model->orderBy('name')->get();
    }

    public function allWithPostCount(): Collection
    {
        return $this->model
            ->withCount('publishedPosts')
            ->orderBy('name')
            ->get();
    }

    public function paginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->withCount('posts')
            ->with('parent:id,name')        // show parent name in admin table
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?Category
    {
        return $this->model->with(['parent', 'children'])->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->model
            ->with(['parent', 'children'])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function childrenOf(int $parentId): Collection
    {
        return $this->model
            ->where('parent_id', $parentId)
            ->withCount('publishedPosts')
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh(['parent', 'children']);
    }

    public function delete(Category $category): bool
    {
        // Children reassign → parent_id = null (nullOnDelete schema-ல் set)
        return (bool) $category->delete();
    }
}
