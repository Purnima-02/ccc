<?php

namespace Domain\Setting\Controllers;

use App\Http\Controllers\Controller;
use Domain\Setting\Actions\ListActivityLogsAction;
use Domain\Setting\ViewModels\SettingViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class SettingController extends Controller
{
    public function index(): InertiaResponse|RedirectResponse
    {
        $viewModel = new SettingViewModel(
            20,
        );

        return Inertia::render('Settings/Index', $viewModel);
    }

    public function fetch(): JsonResponse {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'page' => request()->has('page') ? request()->get('page') : 1,
            'search' => request()->has('search') ? request()->get('search') : null,
            'tab' => request()->has('tab') ? request()->get('tab') : null,
            'isFiltered' => true,
        ];

        $data = [];

        if($params['tab'] === 'activity-logs') {
            $data = (new ListActivityLogsAction())->execute($params);
        }

        return response()->json([
            'status' => true,
            'message' => 'Successfully fetch data',
            'data' => $data,
        ]);
    }
}
