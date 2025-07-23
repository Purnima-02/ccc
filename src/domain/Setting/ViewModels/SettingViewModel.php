<?php

namespace Domain\Setting\ViewModels;

use Spatie\ViewModels\ViewModel;

class SettingViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
    ) {
    }
}
