<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function all(): Collection
    {
        return Category::with('parent')
                       ->orderBy('name')
                       ->get();
    }

    public function active(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function parents(): Collection
    {
        return Category::whereNull('parent_id')
                       ->orderBy('name')
                       ->get();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Category::with('parent')
            ->withCount('posts')
            ->orderByRaw('parent_id IS NULL DESC, name ASC')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Category
    {
        return Category::with(['parent', 'children'])->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->first();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        return (bool) $category->delete();
    }

    public function withPostCounts(): Collection
    {
        return Category::withCount([
            'posts',
            'posts as published_count' => fn($q) =>
                $q->where('status', 'published'),
        ])
        ->withSum('posts', 'views_count')
        ->withSum('posts', 'likes_count')
        ->whereNull('parent_id')
        ->orderByDesc('published_count')
        ->get();
    }
}
