<?php

namespace Domain\Workshop\Requests;

use Domain\Global\Rules\DateRule;
use Domain\Global\Rules\FutureDateOnlyRule;
use Domain\Global\Rules\MultipleDropdownValidate;
use Domain\Global\Traits\Validation;
use Domain\User\Rules\UserExists;
use Domain\Workshop\Data\WorkshopData;
use Domain\Workshop\Data\WorkshopDeleteData;
use Domain\Workshop\Rules\WorkshopExists;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkshopDeleteRequest extends FormRequest
{
    use Validation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            'id' => [
                'required',
                new WorkshopExists()

            ],
            'user' => [
                'required',
                new UserExists()
            ],
        ];
    }

    public function data(): WorkshopDeleteData
    {
        return new WorkshopDeleteData(
            $this->input('id'),
            $this->input('user')
        );
    }
}
