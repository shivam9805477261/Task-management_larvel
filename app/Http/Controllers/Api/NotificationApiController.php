<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class NotificationApiController extends ApiController
{
    public function index(Request $request)
    {
        return $this->success([
            'data' => $request->user()->notifications()->latest()->get(),
        ], 'Notifications fetched successfully');
    }

    public function markRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->markAsRead();

        return $this->success(['data' => $notification], 'Notification marked as read');
    }
}
