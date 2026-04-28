<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function paginate(
        int   $userId,
        array $filters  = [],
        int   $perPage  = 15
    ): LengthAwarePaginator {
        $query = DatabaseNotification::where('notifiable_id',   $userId)
                                     ->where('notifiable_type', \App\Models\User::class)
                                     ->latest();

        if (!empty($filters['type']) && $filters['type'] === 'unread') {
            $query->whereNull('read_at');
        }

        return $query->paginate($perPage);
    }

    public function markAsRead(int $userId, string $notificationId): bool
    {
        $notification = DatabaseNotification::where('id', $notificationId)
            ->where('notifiable_id', $userId)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            return true;
        }

        return false;
    }

    public function markAllAsRead(int $userId): int
    {
        return DatabaseNotification::where('notifiable_id',   $userId)
            ->where('notifiable_type', \App\Models\User::class)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function getUnreadCount(int $userId): int
    {
        return DatabaseNotification::where('notifiable_id',   $userId)
            ->where('notifiable_type', \App\Models\User::class)
            ->whereNull('read_at')
            ->count();
    }

    public function deleteOld(int $userId, int $days = 30): int
    {
        return DatabaseNotification::where('notifiable_id',   $userId)
            ->where('notifiable_type', \App\Models\User::class)
            ->whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays($days))
            ->delete();
    }
}
