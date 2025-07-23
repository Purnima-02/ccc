<?php

namespace Domain\Category\ViewModels;

use Domain\Category\Actions\ListCategoriesAction;
use Domain\Category\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Spatie\ViewModels\ViewModel;

class CategoryViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
        public ?Category $category = null
    ) {
    }

    public function categories(): LengthAwarePaginator
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'tab' => request()->has('tab') ? request()->get('tab') : null,
            'isAssignedTo' => !in_array(getCurrentRole()->name, ['admin', 'super-admin', 'master'], true),
        ];

        return (new ListCategoriesAction())->execute($params);
    }

}
