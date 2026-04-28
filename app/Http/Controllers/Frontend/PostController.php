<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Frontend\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}

    public function index(Request $request)
    {
        $posts = $this->postService->getPublishedPosts($request->only([
            'search', 'category_id', 'tag', 'sort',
        ]));

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Access control
        if (!$post->isPublished()) {
            if (!auth()->check() ||
                (auth()->id() !== $post->user_id &&
                 !auth()->user()->hasPermissionTo('edit any post'))) {
                abort(404);
            }
        }

        $this->postService->recordView($post, "viewed_post_{$post->id}");

        $post->load(['author', 'category', 'tags']);
        $related = $this->postService->getRelatedPosts($post, 3);

        return view('posts.show', compact('post', 'related'));
    }
}
