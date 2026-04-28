<?php

namespace App\Http\Controllers;

use App\Services\Frontend\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $userId        = auth()->id();
        $notifications = $this->notificationService->getPaginated(
            $userId,
            $request->only(['type'])
        );
        $unreadCount   = $this->notificationService->getUnreadCount($userId);

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markAsRead(Request $request, string $id)
    {
        $this->notificationService->markAsRead(auth()->id(), $id);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead(Request $request)
    {
        $count = $this->notificationService->markAllAsRead(auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'count'   => $count,
        ]);
    }
}
