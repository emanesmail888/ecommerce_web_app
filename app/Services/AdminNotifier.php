<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

/** Sends a notification to every admin user (shown in the admin bell). */
class AdminNotifier
{
    public function notify(Notification $notification): void
    {
        $admins = User::admins()->get();

        if ($admins->isNotEmpty()) {
            NotificationFacade::send($admins, $notification);
        }
    }
}
