<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;

interface CommentRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator;
    public function findById(int $id): ?Comment;
    public function create(array $data): Comment;
    public function update(Comment $comment, array $data): Comment;
    public function delete(Comment $comment): bool;
    public function approve(Comment $comment): Comment;
    public function reject(Comment $comment): Comment;
    public function approveMany(array $ids): int;
    public function rejectMany(array $ids): int;
    public function deleteMany(array $ids): int;
    public function getPendingCount(): int;
}
