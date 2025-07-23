<?php

namespace Domain\Notification\Controllers;

use App\Http\Controllers\Controller;
use Domain\Global\Actions\DestroyModelAction;
use Domain\Global\Actions\ManageStatusAction;
use Domain\Notification\Actions\ReadNotificationAction;
use Domain\Notification\Actions\StoreNotificationAction;
use Domain\Notification\Models\Notification;
use Domain\Notification\Requests\NotificationRequest;
use Domain\Notification\Requests\ReadNotificationRequest;
use Domain\Notification\Resources\NotificationResources;
use Domain\Notification\ViewModels\NotificationCreateEditViewModel;
use Domain\Notification\ViewModels\NotificationViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class NotificationController extends Controller
{
    public const INDEX_ROUTE = 'admin.notifications.index';

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function rules():JsonResponse
    {
        return response()->json([
            'status' => true,
            'rules' => (new NotificationRequest())->validations()
        ]);
    }

    public function index(): InertiaResponse {
        $viewModel = new NotificationViewModel();

        return Inertia::render('Notifications/Index', $viewModel);
    }

    public function show(
        Notification $notification,
    ): InertiaResponse {
        $viewModel = new NotificationCreateEditViewModel(
            $notification
        );

        return Inertia::render('Notifications/Create', $viewModel);
    }

    public function store(
        NotificationRequest $notificationRequest,
        StoreNotificationAction $storeNotificationAction
    ): RedirectResponse {

        $existingNotificationBuilder = Notification::where('title', $notificationRequest->data()->title)
            ->where('type', $notificationRequest->data()->type)
            ->where('user_id', auth()->user()->id);

        if($existingNotificationBuilder->exists()) {
            return redirect(route(self::INDEX_ROUTE))->withFlash([
                'type' => 'error',
                'title' => 'Notification is already exist',
                'message' => __('Notification :name is already exist', ['name' => $notificationRequest->data()->title]),
            ]);
        }

        $storeNotificationAction->execute(
            $notificationRequest->data()
        );

        return redirect(route(self::INDEX_ROUTE))->withFlash([
            'type' => 'success',
            'title' => 'Notification Saved',
            'message' => __('Notification :name Saved', ['name' => $notificationRequest->data()->title]),
        ]);
    }

    public function update(
        Notification $notification,
        NotificationRequest $notificationRequest,
        StoreNotificationAction $storeNotificationAction
    ): RedirectResponse {

        $storeNotificationAction->execute(
            $notificationRequest->data(),
            $notification,
        );

        return redirect(route(self::INDEX_ROUTE))->withFlash([
            'type' => 'success',
            'title' => 'Notification Updated',
            'message' => __('Notification :name Updated', ['name' => $notificationRequest->data()->title]),
        ]);
    }

    public function read(
        ReadNotificationRequest $readNotificationRequest,
        ReadNotificationAction $readNotificationAction
    ): JsonResponse {
        $notification = Notification::where('id', $readNotificationRequest->data()->id)->first();

        $readNotificationAction->execute(
            $notification
        );

        return response()->json([
            'status' => true,
            'message' => 'Successfully changed notification read state',
            'notification' => NotificationResources::make($notification),
        ]);
    }

    public function destroy(
        Notification $notification,
        DestroyModelAction $destroyModelAction
    ): RedirectResponse {
        $destroyModelAction->execute($notification);

        return redirect(route(self::INDEX_ROUTE))->withFlash([
            'type' => 'success',
            'title' => 'Notification Deleted',
            'message' => __('Notification :name Delete', ['name' => $notification->title]),
        ]);
    }
}
