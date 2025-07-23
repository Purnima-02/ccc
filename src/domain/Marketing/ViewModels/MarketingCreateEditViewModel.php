<?php

namespace Domain\Marketing\ViewModels;

use App\Models\User;
use Domain\College\Helpers\CollegeHelper;
use Illuminate\Support\Collection;
use Spatie\ViewModels\ViewModel;

class MarketingCreateEditViewModel extends ViewModel
{
    public function __construct(
        public ?User $oldUser = null
    )
    {
    }

    public function marketing(): array
    {
        return [
            'id' => $this->oldUser?->id,
            'name' => $this->oldUser?->name,
            'via' => $this->oldUser->login_via ?? 'email',
            'address' => $this->getUserDetails($this->oldUser)?->address,
            'mobileNumber' => $this->oldUser?->phone,
            'email' => $this->oldUser?->email,
            'username' => $this->oldUser?->username,
            'tab' => 'personal-details',
            'type' => [
                'value' => 'marketing',
                'label' => 'Marketing',
            ],
        ];
    }

    private function getUserDetails($user)
    {
        return $user ? $user->userDetail : null;
    }
}
