<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\Frontend\CommentLikeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentLikeController extends Controller
{
    public function __construct(
        protected CommentLikeService $commentLikeService
    ) {}

    public function toggle(Request $request, Comment $comment): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json([
                'error'    => 'unauthenticated',
                'redirect' => route('login'),
            ], 401);
        }

        $request->validate([
            'type' => ['required', 'in:like,dislike'],
        ]);

        $result = $this->commentLikeService->toggle(
            $comment,
            auth()->user(),
            $request->type
        );

        return response()->json($result);
    }
}
