<?php

namespace Domain\Notification\Actions;

use Domain\Global\Jobs\SendNotificationJob;
use Domain\Notification\Models\Notification;
use Domain\Notification\Data\NotificationData;
use JsonException;

class StoreNotificationAction
{
    /**
     * @throws JsonException
     */
    public function execute(
        NotificationData $notificationData,
        Notification $notification = new Notification(),
        mixed $user = null
    ): void {
        $userId = $user ? $user->id : auth()->user()->id;

        $notification->forceFill([
            'user_id' => $notificationData->user,
            'user_type' => $notificationData->userType,
            'domain' => $notificationData->domain,
            'title' => $notificationData->title,
            'type' => $notificationData->type,
            'data' => json_encode($notificationData->data, JSON_THROW_ON_ERROR | true),
            'message' => $notificationData->message,
            'modified_by' => $userId,
            'added_by' => $userId,
        ]);

        $notification->save();

        $notification->refresh();

        $loggedUserId = auth()->check() ? auth()->user()->id : null;

        if($loggedUserId) {
            SendNotificationJob::dispatch($notification, $user, $loggedUserId);
        }

    }
}
