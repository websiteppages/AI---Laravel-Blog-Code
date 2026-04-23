<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\PostService;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService,
    ) {}

    public function index()
    {
        $posts = $this->postService->getPublishedPosts(12);
        return view('posts.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post    = $this->postService->getPostBySlug($slug);
        $related = $this->postService->getRelatedPosts($post);

        return view('posts.show', compact('post', 'related'));
    }
}
