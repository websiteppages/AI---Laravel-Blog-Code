<?php

namespace App\Services\Backend;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentService
{
    public function __construct(
        protected CommentRepositoryInterface $commentRepository
    ) {}

    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        return $this->commentRepository->paginate($filters, 20);
    }

    public function approve(Comment $comment): Comment
    {
        return $this->commentRepository->approve($comment);
    }

    public function reject(Comment $comment): Comment
    {
        return $this->commentRepository->reject($comment);
    }

    public function bulkAction(string $action, array $ids): int
    {
        return match($action) {
            'approve' => $this->commentRepository->approveMany($ids),
            'reject'  => $this->commentRepository->rejectMany($ids),
            'delete'  => $this->commentRepository->deleteMany($ids),
            default   => 0,
        };
    }

    public function delete(Comment $comment): bool
    {
        return $this->commentRepository->delete($comment);
    }

    public function getPendingCount(): int
    {
        return $this->commentRepository->getPendingCount();
    }
}
