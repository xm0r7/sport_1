<?php

use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

if (!function_exists('logActivity')) {

    function logActivity($action, $description = null)
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'description' => $description,
        ]);
    }

}

if (!function_exists('notify')) {

    /**
     * Create a notification for a specific user.
     */
    function notify(int $userId, string $title, string $message, string $type = 'info', ?string $link = null, ?string $icon = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'link'    => $link,
            'icon'    => $icon,
        ]);
    }

}
