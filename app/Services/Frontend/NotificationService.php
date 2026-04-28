<?php

namespace App\Services\Frontend;

use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function __construct(
        protected NotificationRepositoryInterface $notificationRepository
    ) {}

    public function getPaginated(int $userId, array $filters = []): LengthAwarePaginator
    {
        return $this->notificationRepository->paginate($userId, $filters, 15);
    }

    public function markAsRead(int $userId, string $notificationId): bool
    {
        return $this->notificationRepository->markAsRead($userId, $notificationId);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->notificationRepository->markAllAsRead($userId);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->notificationRepository->getUnreadCount($userId);
    }
}
