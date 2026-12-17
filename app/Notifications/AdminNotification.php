<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Base class for admin-panel notifications (database channel).
 *
 * We store a translation key + parameters instead of a finished sentence,
 * so each notification is shown in whatever language the admin is using.
 */
abstract class AdminNotification extends Notification
{
    abstract protected function payload(): array;

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return $this->payload() + ['icon' => 'fa-bell', 'color' => 'primary', 'params' => []];
    }
}
