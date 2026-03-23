<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'status' => true,
            'notifications' => $request->user()->notifications()->latest()->paginate(10),
            'unread_count' => $request->user()->unreadNotifications()->count()
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث الإشعار كـ مقروء',
            'data' => [
                'order_id' => $notification->data['order_id'] ?? null,
                'order_number' => $notification->data['order_number'] ?? null,
                'target_url' => $notification->data['url'] ?? null,
                'action' => $notification->data['action'] ?? null
            ]
        ]);
    }
}
