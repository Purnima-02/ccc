<?php

namespace Domain\Notification\ViewModels;

use Domain\Notification\Actions\ListNotificationsAction;
use Domain\Notification\Models\Notification;
use Domain\Notification\Resources\NotificationResources;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Spatie\ViewModels\ViewModel;

class NotificationViewModel extends ViewModel
{
    public function __construct(
        public ?Notification $notification = null
    ) {
    }

    public function notifications(): LengthAwarePaginator
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'type' => request()->has('type') ? request()->get('type') : null,
            'user' => auth()->user()->id,
            'isRead' => false,
        ];

        return (new ListNotificationsAction())->execute(false, $params);
    }

    public function notification(): array|NotificationResources
    {
        if ($this->notification) {
            return NotificationResources::make(
                $this->notification
            );
        }

        return [];
    }

    public function types(): Collection
    {
        $currentRouteName = Route::currentRouteName();

        $types = collect([
            [
                'value' => 'all',
                'label' => 'All Types',
            ],
            [
                'label' => 'Government',
                'value' => 'government',
            ],
            [
                'label' => 'Institution',
                'value' => 'institution',
            ],
            [
                'label' => 'Candidate',
                'value' => 'candidate',
            ],
            [
                'label' => 'Company',
                'value' => 'company',
            ],
        ]);

        if ($currentRouteName !== 'admin.notifications.index') {
            $types = $types->filter(function ($type) {
                return $type['value'] !== 'all';
            })->values();
        }

        return $types;
    }
}