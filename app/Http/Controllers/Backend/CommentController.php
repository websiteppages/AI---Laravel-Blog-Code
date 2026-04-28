<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\Admin\CommentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    public function __construct(
        protected CommentService $commentService
    ) {}

    public function index(Request $request)
    {
        return view('admin.comments.index', [
            'comments' => $this->commentService->getPaginated(
                $request->only(['status', 'post_id', 'search'])
            ),
            'pending'  => $this->commentService->getPendingCount(),
        ]);
    }

    public function approve(Comment $comment)
    {
        $this->commentService->approve($comment);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'is_approved' => true]);
        }

        return back()->with('success', 'Comment approved.');
    }

    public function reject(Comment $comment)
    {
        $this->commentService->reject($comment);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'is_approved' => false]);
        }

        return back()->with('success', 'Comment rejected.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action'        => ['required', 'in:approve,reject,delete'],
            'comment_ids'   => ['required', 'array', 'min:1'],
            'comment_ids.*' => ['integer', 'exists:comments,id'],
        ]);

        $count  = $this->commentService->bulkAction(
            $request->input('action'),
            $request->input('comment_ids')
        );

        $labels = ['approve' => 'approved', 'reject' => 'rejected', 'delete' => 'deleted'];
        $label  = $labels[$request->input('action')] ?? 'updated';

        return back()->with('success',
            "{$count} " . Str::plural('comment', $count) . " {$label}.");
    }

    public function destroy(Comment $comment)
    {
        $this->commentService->delete($comment);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Comment deleted.');
    }
}
