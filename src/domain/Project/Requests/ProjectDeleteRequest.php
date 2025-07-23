<?php

namespace Domain\Project\Requests;

use Domain\Global\Rules\DateRule;
use Domain\Global\Rules\FutureDateOnlyRule;
use Domain\Global\Rules\MultipleDropdownValidate;
use Domain\Global\Traits\Validation;
use Domain\User\Rules\UserExists;
use Domain\Project\Data\ProjectData;
use Domain\Project\Data\ProjectDeleteData;
use Domain\Project\Rules\ProjectExists;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectDeleteRequest extends FormRequest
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
                new ProjectExists()

            ],
            'user' => [
                'required',
                new UserExists()
            ],
        ];
    }

    public function data(): ProjectDeleteData
    {
        return new ProjectDeleteData(
            $this->input('id'),
            $this->input('user')
        );
    }
}
