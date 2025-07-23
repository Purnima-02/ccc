<?php

namespace Domain\Vacancy\ViewModels;

use Domain\Vacancy\Actions\ListVacanciesAction;
use Domain\Vacancy\Models\Vacancy;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Spatie\ViewModels\ViewModel;

class VacancyViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
        public ?Vacancy $project = null
    ) {
    }

    public function vacancies(): LengthAwarePaginator
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'isBelongsToMe' => !in_array(getCurrentRole()->name, ['admin', 'master', 'super-admin'], true),
        ];

        return (new ListVacanciesAction())->execute($params);
    }

}
