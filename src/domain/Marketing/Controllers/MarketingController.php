<?php

namespace Domain\Marketing\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Domain\Marketing\ViewModels\MarketingCreateEditViewModel;
use Domain\Marketing\ViewModels\MarketingViewModel;
use Domain\Global\Actions\StoreEmployeeAction;
use Domain\Global\Requests\EmployeeRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use JsonException;
use Support\Helper\Helper;
use Throwable;

class MarketingController extends Controller
{
    use Helper;

    public const INDEX_ROUTE = 'admin.marketing.index';

    public function rules():JsonResponse
    {
        return response()->json([
            'status' => true,
            'rules' => (new EmployeeRequest())->validations()
        ]);
    }

    public function index(): InertiaResponse|RedirectResponse
    {
        $viewModel = new MarketingViewModel(
            20,
        );

        return Inertia::render('Marketing/Index', $viewModel);
    }

    public function create(): InertiaResponse
    {
        $viewModel = new MarketingCreateEditViewModel();

        return Inertia::render('Marketing/Create', $viewModel);
    }

    public function show(User $user): InertiaResponse
    {
        $viewModel = new MarketingCreateEditViewModel($user);

        return Inertia::render('Marketing/Create', $viewModel);
    }

    /**
     * @throws JsonException
     */
    public function store(
        EmployeeRequest     $employeeRequest,
        StoreEmployeeAction $storeMarketingAction,
    ) {
        $storeMarketingAction->execute(
            $employeeRequest->data(),
        );

        DB::commit();

        return redirect(route(self::INDEX_ROUTE))->withFlash([
            'type' => 'success',
            'title' => 'Marketing Saved',
            'message' => __('Marketing :name Saved', ['name' => $employeeRequest->data()->name]),
        ]);
    }

    public function update(
        User                $user,
        EmployeeRequest     $employeeRequest,
        StoreEmployeeAction $storeMarketingAction,
    ) {
        try {
            DB::beginTransaction();

            $storeMarketingAction->execute(
                $employeeRequest->data(),
                $user,
                'update'
            );

            DB::commit();

            return redirect(route(self::INDEX_ROUTE))->withFlash([
                'type' => 'success',
                'title' => 'Marketing Updated',
                'message' => __('Marketing :name Updated', ['name' => $employeeRequest->data()->name]),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }

    public function destroy(User $user)
    {
        try {
            DB::beginTransaction();

            $user->delete();

            DB::commit();

            return redirect(route(self::INDEX_ROUTE))->withFlash([
                'type' => 'success',
                'title' => 'Marketing Deleted',
                'message' => __('Marketing :name Deleted', ['name' => $user->first_name]),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }
}
