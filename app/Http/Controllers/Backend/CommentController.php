<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::with([
            'user:id,name,avatar',
            'post:id,title,slug',
            'parent:id,body',
        ])
        ->withCount(['likes', 'dislikes'])
        ->latest();

        // Status filter
        if ($request->filled('status')) {
            match($request->status) {
                'approved' => $query->where('is_approved', true),
                'pending'  => $query->where('is_approved', false),
                default    => null,
            };
        }

        if ($request->filled('post_id')) {
            $query->where('post_id', $request->post_id);
        }

        if ($request->filled('search')) {
            $query->where('body', 'like', '%' . $request->search . '%');
        }

        $comments = $query->paginate(20)->withQueryString();
        $pending  = Comment::where('is_approved', false)->count();

        return view('admin.comments.index', compact('comments', 'pending'));
    }

    // ── Single approve ────────────────────────────────────────
    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment approved.',
                'is_approved' => true,
            ]);
        }

        return back()->with('success', 'Comment approved.');
    }

    // ── Single reject ─────────────────────────────────────────
    public function reject(Comment $comment)
    {
        $comment->update(['is_approved' => false]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Comment rejected.',
                'is_approved'=> false,
            ]);
        }

        return back()->with('success', 'Comment rejected.');
    }

    // ── Bulk actions ──────────────────────────────────────────
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action'        => ['required', 'in:approve,reject,delete'],
            'comment_ids'   => ['required', 'array', 'min:1'],
            'comment_ids.*' => ['integer', 'exists:comments,id'],
        ]);

        $ids    = $request->comment_ids;
        $action = $request->action;
        $count  = 0;

        match($action) {
            'approve' => $count = Comment::whereIn('id', $ids)
                                         ->update(['is_approved' => true]),
            'reject'  => $count = Comment::whereIn('id', $ids)
                                         ->update(['is_approved' => false]),
            'delete'  => $count = Comment::whereIn('id', $ids)->delete(),
        };

        $labels = [
            'approve' => 'approved',
            'reject'  => 'rejected',
            'delete'  => 'deleted',
        ];

        return back()->with('success',
            "{$count} " . Str::plural('comment', $count)
            . " {$labels[$action]} successfully."
        );
    }

    // ── Delete single ─────────────────────────────────────────
    public function destroy(Comment $comment)
    {
        $comment->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Comment deleted.');
    }
}
