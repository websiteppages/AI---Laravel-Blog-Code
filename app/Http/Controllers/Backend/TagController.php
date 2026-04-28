<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\Admin\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __construct(
        protected TagService $tagService
    ) {}

    public function index()
    {
        return view('admin.tags.index', [
            'tags' => $this->tagService->getPaginated(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:50', 'unique:tags,name'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $this->tagService->create($request->only(['name', 'color']));

        return back()->with('success', "Tag \"{$request->name}\" created!");
    }

    public function destroy(Tag $tag)
    {
        $this->tagService->delete($tag);
        return back()->with('success', "Tag \"{$tag->name}\" deleted.");
    }
}
