<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\Admin\CategoryService;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index()
    {
        // ✅ 'view categories' permission
        $this->authorize('viewAny', Category::class);

        $categories = $this->categoryService->getPaginated();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create', Category::class);

        $parents = Category::whereNull('parent_id')
                            ->orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(CategoryRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = $this->categoryService->create($request->validated());
        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" created.");
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category);

        $parents = Category::whereNull('parent_id')
                            ->where('id', '!=', $category->id)
                            ->orderBy('name')->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);

        $this->categoryService->update($category, $request->validated());
        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" updated.");
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        try {
            $this->categoryService->delete($category);
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category deleted.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
