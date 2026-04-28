<?php

namespace App\Repositories\Contracts;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface
{
    public function paginate(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function markAsRead(int $userId, string $notificationId): bool;
    public function markAllAsRead(int $userId): int;
    public function getUnreadCount(int $userId): int;
    public function deleteOld(int $userId, int $days = 30): int;
}
