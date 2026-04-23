<?php

// app/Http/Controllers/Frontend/LikeController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Frontend\LikeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __construct(
        protected LikeService $likeService
    ) {}

    public function toggle(Request $request, Post $post): JsonResponse
    {
        $result = $this->likeService->toggleLike($post, $request->user());

        return response()->json($result);
    }
}
