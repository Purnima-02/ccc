<?php

namespace Domain\WorkshopName\ViewModels;

use Domain\Branch\Models\Branch;
use Domain\WorkshopName\Models\WorkshopName;
use Illuminate\Support\Facades\Auth;
use Spatie\ViewModels\ViewModel;

class WorkshopNameCreateEditViewModel extends ViewModel
{
    public function __construct(
        public ?WorkshopName $oldWorkshopName = null
    )
    {
    }

    public function workshopsNames(): array
    {
        return [
            'id' => $this->oldWorkshopName?->id,
            'name' => $this->oldWorkshopName?->name,
        ];
    }
}
