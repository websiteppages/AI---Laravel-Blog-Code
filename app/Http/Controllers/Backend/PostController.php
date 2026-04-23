<?php

namespace App\Http\Controllers\Backend; // ← Backend namespace

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Models\Tag;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Services\Backend\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        protected PostService                 $postService,
        protected PostRepositoryInterface     $postRepository,
        protected CategoryRepositoryInterface $categoryRepository,
    ) {}

    public function index(Request $request)
    {
        // Permission check
        abort_unless(
            auth()->user()->hasPermissionTo('post.viewAny'),
            403,
            'You do not have permission to view posts.'
        );

        $filters = $request->only([
            'search', 'status', 'category_id', 'user_id',
        ]);

        $posts = $this->postService->getPaginatedPosts($filters);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        abort_unless(
            auth()->user()->hasPermissionTo('post.create'),
            403
        );

        $categories = $this->categoryRepository->active();
        $tags       = Tag::orderBy('name')->get();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(PostRequest $request)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('post.create'),
            403
        );

        // 'action' button value handle
        $action = $request->input('action', 'draft');

        if ($action === 'publish') {
            $request->merge(['status' => 'published']);
        } else {
            $request->merge(['status' => 'draft']);
        }

        $post = $this->postService->createFromRequest($request, auth()->id());

        return redirect()
            ->route('admin.posts.index')
            ->with('success', "Post \"{$post->title}\" "
                . ($action === 'publish' ? 'published' : 'saved as draft')
                . " successfully.");
    }

    public function edit(Post $post)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('post.edit'),
            403
        );

        // Author → own posts மட்டும் edit செய்யலாம்
        if (auth()->user()->isAuthor()) {
            abort_unless(
                $post->user_id === auth()->id(),
                403,
                'You can only edit your own posts.'
            );
        }

        $categories = $this->categoryRepository->active();
        $tags       = Tag::orderBy('name')->get();
        $post->load(['tags', 'category']);

        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(PostRequest $request, Post $post)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('post.edit'),
            403
        );

        if (auth()->user()->isAuthor()) {
            abort_unless(
                $post->user_id === auth()->id(),
                403
            );
        }

        $updated = $this->postService->updateFromRequest($request, $post);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', "Post \"{$updated->title}\" updated.");
    }

    public function destroy(Post $post)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('post.delete'),
            403
        );

        $this->postService->delete($post);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}
