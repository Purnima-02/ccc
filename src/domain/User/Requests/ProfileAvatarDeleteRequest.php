<?php

namespace Domain\User\Requests;

use Domain\Global\Traits\Validation;
use Domain\User\Data\ProfileAvatarDeleteData;
use Domain\User\Rules\UserExists;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileAvatarDeleteRequest extends FormRequest
{
    use Validation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => [
                'required',
                Rule::in(['company', 'candidate', 'government', 'institution', 'marketing'])
            ],
            'user' => [
                'required',
                new UserExists()
            ],
        ];
    }

    public function data(): ProfileAvatarDeleteData
    {
        return new ProfileAvatarDeleteData(
            $this->input('role'),
            $this->input('user'),
        );
    }
}
