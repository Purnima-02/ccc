<?php

namespace Domain\Category\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Domain\Category\Actions\ListCategoriesAction;
use Domain\Category\Actions\StoreCategoryAction;
use Domain\Category\Models\Category;
use Domain\Category\Requests\CategoryRequest;
use Domain\Category\ViewModels\CategoryCreateEditViewModel;
use Domain\Category\ViewModels\CategorySingleViewModel;
use Domain\Category\ViewModels\CategoryViewModel;
use Domain\Global\Actions\ManageStatusAction;
use Domain\Notification\Actions\StoreNotificationAction;
use Domain\Notification\Data\NotificationData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use JsonException;
use Support\Helper\Helper;
use Throwable;

class CategoryController extends Controller
{
    use Helper;

    public const INDEX_ROUTE = 'admin.categories.index';
    public string $tab = 'approved';

    public function fetch(
        ListCategoriesAction $listCategoriesAction
    ): JsonResponse {

        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 20,
            'search' => request()->has('search') ? request()->get('search') : null,
            'type' => request()->has('type') ? request()->get('type') : null,
            'parentId' => request()->has('parentId') ? request()->get('parentId') : null,
            'tab' => request()->has('tab') ? request()->get('tab') : null,
        ];

        return response()->json([
            'status' => true,
            'message' => 'Successfully fetch categories',
            'categories' => $listCategoriesAction->execute($params, false),
        ]);
    }

    public function rules():JsonResponse
    {
        return response()->json([
            'status' => true,
            'rules' => (new CategoryRequest())->validations()
        ]);
    }

    public function index(): InertiaResponse|RedirectResponse
    {
        $viewModel = new CategoryViewModel(
            20,
        );

        return Inertia::render('Categories/Index', $viewModel);
    }

    public function create(): InertiaResponse
    {
        $viewModel = new CategoryCreateEditViewModel();

        return Inertia::render('Categories/Create', $viewModel);
    }

    public function show(Category $category): InertiaResponse
    {
        $viewModel = new CategoryCreateEditViewModel($category);

        return Inertia::render('Categories/Create', $viewModel);
    }

    public function view(Category $category): InertiaResponse
    {
        $viewModel = new CategorySingleViewModel($category);

        return Inertia::render('Categories/View', $viewModel);
    }

    public function store(
        CategoryRequest $categoryRequest,
        StoreCategoryAction $storeCategoryAction
    ) {
        DB::beginTransaction();

        $category = $storeCategoryAction->execute($categoryRequest->data());

        $role = getCurrentRole()->name;

        if ($role === 'company') {
            $this->tab = 'pending-approval';

            $adminUser = findUserByUsername();
            $companyUser = findUserById(auth()->user()->id);

            $this->sendNotifications(
                $adminUser,
                $companyUser,
                $category->id
            );
        }

        DB::commit();

        return redirect(route(self::INDEX_ROUTE, ['tab' => $this->tab]))->withFlash([
            'type' => 'success',
            'title' => __('Category :state', [
                'state' => $role === 'company' ? 'sent to approval list' : 'Saved'
            ]),
            'message' => __('Category :title :state', [
                'title' => $categoryRequest->data()->title,
                'state' => $role === 'company'
                    ? 'sent to approval list, waiting for admin approval'
                    : 'Saved'
            ]),
        ]);
    }

    public function update(
        Category $category,
        CategoryRequest $categoryRequest,
        StoreCategoryAction $storeCategoryAction,
    ) {
        try {
            DB::beginTransaction();

            $storeCategoryAction->execute(
                $categoryRequest->data(),
                $category
            );

            if(getCurrentRole()->name === 'company') {
                $this->tab = 'pending-approval';
            }

            DB::commit();

            return redirect(route(self::INDEX_ROUTE, ['tab' => $this->tab]))->withFlash([
                'type' => 'success',
                'title' => 'Category Updated',
                'message' => __('Category :title Updated', ['title' => $categoryRequest->data()->title]),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }

    public function status(
        Category $category,
        Request $request,
        ManageStatusAction $manageStatusAction,
    ): RedirectResponse {
        $manageStatusAction->execute($category, $request, column: 'is_approved', target: 'isApproved');

        $companyUser = findUserById($category->addedBy->id);

        $notificationAction = new StoreNotificationAction();

        $state = $request->isApproved ? 'approved' : 'rejected';

        $notificationAction->execute(
            new NotificationData(
                $companyUser->id,
                'company',
                $state,
                __('Category :state', [
                    'state' => $state
                ]),
                __('Your category has been :state by the admin', [
                    'state' => $state
                ]),
            ),
            user: $companyUser
        );

        return redirect(route(self::INDEX_ROUTE, [
            'tab' => $request->tab
        ]))->withFlash([
            'type' => $request->isApproved ? 'success' : 'warning',
            'title' => 'Category '.($request->isApproved ? 'Approved' : 'Rejected'),
            'message' => __(':name '.($request->isApproved ? 'Approved' : 'Rejected'), ['name' => $category->title]),
        ]);
    }
    public function destroy(Category $category)
    {
        try {
            DB::beginTransaction();

            $category->delete();

            DB::commit();

            return redirect(route(self::INDEX_ROUTE))->withFlash([
                'type' => 'success',
                'title' => 'Category Deleted',
                'message' => __('Student :title Deleted', ['title' => $category->title]),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }

    /**
     * @throws JsonException
     */
    private function sendNotifications(User $adminUser, User $companyUser, ?string $categoryId = null): void
    {
        $data = [
            'hasRoute' => true,
            'routeName' => 'Edit Category',
            'route' => route('admin.categories.show', $categoryId),
        ];

        $notificationAction = new StoreNotificationAction();

        $notificationAction->execute(
            new NotificationData(
                $adminUser->id,
                'admin',
                domainStates('created'),
                'Category Created',
                'You\'ve received a new category for approval, please check',
                data: $data
            ),
            user: $adminUser
        );

        $notificationAction->execute(
            new NotificationData(
                $companyUser->id,
                'company',
                domainStates('created'),
                'Category Created',
                'Your category has been sent for admin approval, please wait',
                data: $data
            ),
            user: $companyUser
        );
    }
}
