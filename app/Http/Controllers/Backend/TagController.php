<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        // ✅ Policy use — 'view tags' permission check
        $this->authorize('viewAny', Tag::class);

        $tags = Tag::withCount('posts')
                   ->orderBy('name')
                   ->paginate(20);

        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Tag::class);

        $request->validate([
            'name'  => ['required', 'string', 'max:60', 'unique:tags,name'],
            'color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);

        $tag = Tag::create([
            'name'  => $request->name,
            'color' => $request->color,
        ]);

        return back()->with('success', "Tag \"{$tag->name}\" created.");
    }

    public function destroy(Tag $tag)
    {
        $this->authorize('delete', $tag);

        $tag->delete();
        return back()->with('success', "Tag \"{$tag->name}\" deleted.");
    }
}
