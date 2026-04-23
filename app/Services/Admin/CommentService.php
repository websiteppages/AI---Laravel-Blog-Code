<?php

namespace App\Services\Admin;

use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentService
{
    public function getPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Comment::with([
            'user:id,name,avatar',
            'post:id,title,slug',
            'parent:id,body',
        ])
        ->withCount(['likes', 'dislikes'])
        ->latest();

        // Status filter
        if (isset($filters['status'])) {
            match($filters['status']) {
                'approved' => $query->where('is_approved', true),
                'pending'  => $query->where('is_approved', false),
                default    => null,
            };
        }

        // Post filter
        if (!empty($filters['post_id'])) {
            $query->where('post_id', $filters['post_id']);
        }

        // Search
        if (!empty($filters['search'])) {
            $query->where('body', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function approve(Comment $comment): Comment
    {
        $comment->update(['is_approved' => true]);
        return $comment;
    }

    public function reject(Comment $comment): Comment
    {
        $comment->update(['is_approved' => false]);
        return $comment;
    }

    public function approveMany(array $ids): int
    {
        return Comment::whereIn('id', $ids)
                      ->update(['is_approved' => true]);
    }

    public function rejectMany(array $ids): int
    {
        return Comment::whereIn('id', $ids)
                      ->update(['is_approved' => false]);
    }

    public function deleteMany(array $ids): int
    {
        return Comment::whereIn('id', $ids)->delete();
    }

    public function getPendingCount(): int
    {
        return Comment::where('is_approved', false)->count();
    }
}
