<?php

namespace App\Repositories\Eloquent;

use App\Models\PostReport;
use App\Repositories\Contracts\PostReportRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PostReportRepository implements PostReportRepositoryInterface
{
    public function paginate(
        array $filters = [],
        int   $perPage = 20
    ): LengthAwarePaginator {
        $query = PostReport::with([
            'post:id,title,slug,user_id',
            'post.author:id,name',
            'user:id,name,email',
            'reviewer:id,name',
        ])->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['reason'])) {
            $query->where('reason', $filters['reason']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?PostReport
    {
        return PostReport::with([
            'post.author', 'post.category', 'user', 'reviewer',
        ])->find($id);
    }

    public function create(array $data): PostReport
    {
        return PostReport::create($data);
    }

    public function update(PostReport $report, array $data): PostReport
    {
        $report->update($data);
        return $report->fresh();
    }

    public function delete(PostReport $report): bool
    {
        return (bool) $report->delete();
    }

    public function updateMany(array $ids, array $data): int
    {
        return PostReport::whereIn('id', $ids)->update($data);
    }

    public function getPendingCount(): int
    {
        return PostReport::where('status', 'pending')->count();
    }

    public function getStats(): array
    {
        return [
            'total'     => PostReport::count(),
            'pending'   => PostReport::where('status', 'pending')->count(),
            'reviewed'  => PostReport::where('status', 'reviewed')->count(),
            'actioned'  => PostReport::where('status', 'actioned')->count(),
            'dismissed' => PostReport::where('status', 'dismissed')->count(),
        ];
    }

    public function existsForUser(int $postId, int $userId): bool
    {
        return PostReport::where('post_id', $postId)
                         ->where('user_id', $userId)
                         ->exists();
    }
}
