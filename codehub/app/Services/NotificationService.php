<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function create($userId, $type, $message, $isRead = false)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message,
            'is_read' => $isRead,
        ]);
    }
}
