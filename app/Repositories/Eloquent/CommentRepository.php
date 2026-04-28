<?php

namespace App\Repositories\Eloquent;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentRepository implements CommentRepositoryInterface
{
    public function paginate(
        array $filters = [],
        int   $perPage = 20
    ): LengthAwarePaginator {
        $query = Comment::with([
            'user:id,name,avatar',
            'post:id,title,slug',
            'parent:id,body',
        ])
        ->withCount(['likes', 'dislikes'])
        ->latest();

        if (!empty($filters['status'])) {
            match($filters['status']) {
                'approved' => $query->where('is_approved', true),
                'pending'  => $query->where('is_approved', false),
                default    => null,
            };
        }

        if (!empty($filters['post_id'])) {
            $query->where('post_id', $filters['post_id']);
        }

        if (!empty($filters['search'])) {
            $query->where('body', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?Comment
    {
        return Comment::with(['user', 'post', 'parent'])->find($id);
    }

    public function create(array $data): Comment
    {
        return Comment::create($data);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment->fresh();
    }

    public function delete(Comment $comment): bool
    {
        return (bool) $comment->delete();
    }

    public function approve(Comment $comment): Comment
    {
        $comment->update(['is_approved' => true]);
        return $comment->fresh();
    }

    public function reject(Comment $comment): Comment
    {
        $comment->update(['is_approved' => false]);
        return $comment->fresh();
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
