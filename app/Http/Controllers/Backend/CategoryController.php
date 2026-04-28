<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Services\Admin\CategoryService;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService             $categoryService,
        protected CategoryRepositoryInterface $categoryRepository,
    ) {}

    public function index()
    {
        return view('admin.categories.index', [
            'categories' => $this->categoryService->getPaginated(),
        ]);
    }

    public function create()
    {
        return view('admin.categories.create', [
            'parents' => $this->categoryService->getParents(),
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $category = $this->categoryService->create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" created.");
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'parents'  => $this->categoryRepository->parents()
                              ->where('id', '!=', $category->id),
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->categoryService->update($category, $request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" updated.");
    }

    public function destroy(Category $category)
    {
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
