<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Frontend\BookmarkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function __construct(
        protected BookmarkService $bookmarkService
    ) {}

    // Toggle bookmark
    public function toggle(Request $request, Post $post): JsonResponse
    {
        $result = $this->bookmarkService->toggle($post, auth()->user());
        return response()->json($result);
    }

    // User's bookmarks page
    public function index()
    {
        $bookmarks = $this->bookmarkService
            ->getUserBookmarks(auth()->user());

        return view('posts.bookmarks', compact('bookmarks'));
    }
}
