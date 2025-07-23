<?php

namespace Domain\Terminal\ViewModels;

use Domain\WorkshopName\Actions\ListWorkshopsNamesAction;
use Domain\WorkshopName\Models\WorkshopName;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\ViewModels\ViewModel;

class TerminalViewModel extends ViewModel
{
    public function __construct() {
    }
}
