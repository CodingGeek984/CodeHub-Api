<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityService
{
    public function log($userId, $action, $entityType, $entityId)
    {
        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId
        ]);
    }
}
