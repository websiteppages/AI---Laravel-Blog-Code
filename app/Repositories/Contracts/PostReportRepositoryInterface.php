<?php

namespace App\Repositories\Contracts;

use App\Models\PostReport;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostReportRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator;
    public function findById(int $id): ?PostReport;
    public function create(array $data): PostReport;
    public function update(PostReport $report, array $data): PostReport;
    public function delete(PostReport $report): bool;
    public function updateMany(array $ids, array $data): int;
    public function getPendingCount(): int;
    public function getStats(): array;
    public function existsForUser(int $postId, int $userId): bool;
}
