<?php

namespace App\Services\Backend;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    public function getPaginated(): LengthAwarePaginator
    {
        return $this->categoryRepository->paginate(20);
    }

    public function getAll(): Collection
    {
        return $this->categoryRepository->all();
    }

    public function getParents(): Collection
    {
        return $this->categoryRepository->parents();
    }

    public function getActive(): Collection
    {
        return $this->categoryRepository->active();
    }

    public function create(array $data): Category
    {
        $data['slug'] = $this->resolveSlug(
            $data['slug'] ?? null,
            $data['name']
        );
        return $this->categoryRepository->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $data['slug'] = $this->resolveSlug(
            $data['slug'] ?? null,
            $data['name'],
            $category->id
        );
        return $this->categoryRepository->update($category, $data);
    }

    public function delete(Category $category): bool
    {
        if ($category->posts()->exists()) {
            throw new \RuntimeException(
                "Cannot delete \"{$category->name}\" — it has posts assigned."
            );
        }
        return $this->categoryRepository->delete($category);
    }

    private function resolveSlug(
        ?string $slug,
        string  $name,
        ?int    $excludeId = null
    ): string {
        $base   = Str::slug($slug ?: $name);
        $unique = $base;
        $count  = 1;

        while (
            Category::where('slug', $unique)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $unique = "{$base}-{$count}";
            $count++;
        }

        return $unique;
    }
}
