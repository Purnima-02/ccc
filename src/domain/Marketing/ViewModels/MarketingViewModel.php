<?php

namespace Domain\Marketing\ViewModels;

use Domain\Marketing\Actions\ListMarketingUsersAction;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\ViewModels\ViewModel;

class MarketingViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
    ) {
    }

    public function marketing(): LengthAwarePaginator
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'isAssignedTo' => false,
            'roles' => ['marketing'],
        ];

        return (new ListMarketingUsersAction())->execute($params);
    }
}
