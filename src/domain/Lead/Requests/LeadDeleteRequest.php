<?php

namespace Domain\Lead\Requests;

use Domain\Lead\Data\LeadDeleteData;
use Domain\Lead\Rules\LeadExists;
use Domain\Global\Traits\Validation;
use Domain\User\Rules\UserExists;
use Illuminate\Foundation\Http\FormRequest;

class LeadDeleteRequest extends FormRequest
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
                new LeadExists()
            ],
            'user' => [
                'required',
                new UserExists()
            ],
        ];
    }

    public function data(): LeadDeleteData
    {
        return new LeadDeleteData(
            $this->input('id'),
            $this->input('user'),
        );
    }
}
