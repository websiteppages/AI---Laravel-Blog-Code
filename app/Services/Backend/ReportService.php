<?php

namespace App\Services\Backend;

use App\Models\PostReport;
use App\Repositories\Contracts\PostReportRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportService
{
    public function __construct(
        protected PostReportRepositoryInterface $reportRepository
    ) {}

    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        return $this->reportRepository->paginate($filters, 20);
    }

    public function findById(int $id): ?PostReport
    {
        return $this->reportRepository->findById($id);
    }

    public function update(PostReport $report, array $data, bool $archivePost = false): PostReport
    {
        $data['reviewed_by'] = auth()->id();
        $data['reviewed_at'] = now();

        $updated = $this->reportRepository->update($report, $data);

        if ($archivePost && $data['status'] === 'actioned') {
            $report->post?->update(['status' => 'archived']);
        }

        return $updated;
    }

    public function delete(PostReport $report): bool
    {
        return $this->reportRepository->delete($report);
    }

    public function bulkUpdate(array $ids, string $status): int
    {
        return $this->reportRepository->updateMany($ids, [
            'status'      => $status,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);
    }

    public function getPendingCount(): int
    {
        return $this->reportRepository->getPendingCount();
    }

    public function getStats(): array
    {
        return $this->reportRepository->getStats();
    }
}
