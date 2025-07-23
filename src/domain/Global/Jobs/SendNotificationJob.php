<?php

namespace Domain\Global\Jobs;

use Domain\Global\Events\NotificationEvent;
use Domain\Notification\Models\Notification;
use Domain\Notification\Services\PushNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Notification $notification;
    protected mixed $user = null;
    protected mixed $loggedUserId = null;

    public function __construct(
        Notification $notification,
        mixed $user = null,
        mixed $loggedUserId = null,
    )
    {
        $this->notification = $notification;
        $this->user = $user;
        $this->loggedUserId = $loggedUserId;
    }

    public function handle(): void
    {
        event(new NotificationEvent($this->notification->message));

        (new PushNotification())->execute($this->notification, !is_null($this->notification->data));

        Cache::forget("user_notifications_{$this->loggedUserId}");
    }
}
