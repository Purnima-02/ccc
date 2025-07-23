<?php

namespace Domain\Job\ViewModels;

use Domain\Global\Helpers\EmployeeHelper;
use Illuminate\Support\Collection;
use Spatie\ViewModels\ViewModel;

class JobViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
    ) {
    }

    public function jobTypes(): Collection
    {
        return (new EmployeeHelper())->workModes();
    }

    public function datePosted(): Collection
    {
        return collect([
            [
                'value' => '1-hr-ago',
                'label' => '1 Hour ago',
            ],
            [
                'value' => '24-hr-ago',
                'label' => '24 Hours ago',
            ],
            [
                'value' => '1-week-ago',
                'label' => '1 Week ago',
            ],
            [
                'value' => '1-month-ago',
                'label' => '1 Month ago',
            ],
            [
                'value' => '3-months-ago',
                'label' => '3 Months ago',
            ],
            [
                'value' => '6-months-ago',
                'label' => '6 Months ago',
            ],
            [
                'value' => '1-year-ago',
                'label' => '1 Year ago',
            ],
        ]);
    }

}
