<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Services\Admin\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        protected PostService                 $postService,
        protected CategoryRepositoryInterface $categoryRepository,
        protected TagRepositoryInterface      $tagRepository,
    ) {}

    public function index(Request $request)
    {
        $user    = auth()->user();
        $filters = $request->only(['search', 'status', 'category_id']);

        // Authors see only their own posts
        if (!$user->hasPermissionTo('edit any post')) {
            $filters['user_id'] = $user->id;
        }

        return view('admin.posts.index', [
            'posts'      => $this->postService->getPaginatedPosts($filters),
            'categories' => $this->categoryRepository->parents(),
        ]);
    }

    public function create()
    {
        //$this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'categories' => $this->categoryRepository->active(),
            'tags'       => $this->tagRepository->all(),
        ]);
    }

    public function store(PostRequest $request)
    {
        //$this->authorize('create', Post::class);

        if (!auth()->user()->hasPermissionTo('publish posts')) {
            $request->merge(['status' => 'draft']);
        }

        $post = $this->postService->createFromRequest($request, auth()->id());

        return redirect()
            ->route('admin.posts.index')
            ->with('success', "Post \"{$post->title}\" created successfully.");
    }

    public function edit(Post $post)
    {
        //$this->authorize('update', $post);

        $post->load(['tags', 'category']);

        return view('admin.posts.edit', [
            'post'       => $post,
            'categories' => $this->categoryRepository->active(),
            'tags'       => $this->tagRepository->all(),
        ]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        if (!auth()->user()->hasPermissionTo('publish posts')
            && $request->input('status') === 'published') {
            $request->merge(['status' => 'draft']);
            session()->flash('warning', 'Saved as draft. You need publish permission.');
        }

        $updated = $this->postService->updateFromRequest($request, $post);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', "Post \"{$updated->title}\" updated.");
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $this->postService->delete($post);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted.');
    }
}
