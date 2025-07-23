<?php

namespace Domain\Category\Requests;

use Domain\Category\Data\CategoryDeleteData;
use Domain\Category\Rules\CategoryExists;
use Domain\Global\Traits\Validation;
use Domain\User\Rules\UserExists;
use Illuminate\Foundation\Http\FormRequest;

class CategoryDeleteRequest extends FormRequest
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
                new CategoryExists()
            ],
            'user' => [
                'required',
                new UserExists()
            ],
        ];
    }

    public function data(): CategoryDeleteData
    {
        return new CategoryDeleteData(
            $this->input('id'),
            $this->input('user'),
        );
    }
}
