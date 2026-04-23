<?php

namespace App\Services\Backend;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository,
    ) {}

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->paginated($perPage);
    }

    public function create(array $data): Category
    {
        $category = $this->categoryRepository->create($data);
        Cache::forget('home.categories');
        return $category;
    }

    public function update(Category $category, array $data): Category
    {
        $updated = $this->categoryRepository->update($category, $data);
        Cache::forget('home.categories');
        return $updated;
    }

    public function delete(Category $category): bool
    {
        if ($category->posts()->exists()) {
            throw new \RuntimeException('Cannot delete a category that has posts.');
        }

        $result = $this->categoryRepository->delete($category);
        Cache::forget('home.categories');
        return $result;
    }
}
