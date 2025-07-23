<?php

namespace Domain\Category\Requests;

use Domain\Category\Data\CategoryData;
use Domain\Category\Rules\CategoryExists;
use Domain\Global\Rules\MultipleDropdownValidate;
use Domain\Global\Rules\TextOnly;
use Domain\Global\Traits\Validation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    use Validation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->request->get('id');
        return [
            'title' => [
                'required',
                'string',
                'max:40',
            ],
            'isParent' => [
                'required',
                Rule::in(['parent', 'child'])
            ],
            'parent' => [
                'required_if:isParent,child',
                function ($attribute, $value, $fail) {
                    if (request()->input('isParent') === 'child') {
                        if (!is_array($value)) {
                            $fail("The $attribute field must be an array.");
                        }

                        $validator = new MultipleDropdownValidate(existsRule: new CategoryExists());
                        if (!$validator->passes($attribute, $value)) {
                            $fail($validator->message());
                        }
                    }
                },
            ],
        ];
    }

    public function data(): CategoryData
    {
        return new CategoryData(
            $this->input('id'),
            $this->input('title'),
            $this->input('isParent') === 'parent',
            $this->input('parent'),
        );
    }

    public function validations(): array
    {
        return [
            'title' => [
                [
                    'type' => 'required',
                    'limit' => null,
                    'message' => 'The title field is required'
                ],
                [
                    'type' => 'string',
                    'limit' => null,
                    'message' => 'Title must be a string'
                ],
                [
                    'type' => 'max',
                    'limit' => 40,
                    'message' => 'Title cannot exceed 40 characters'
                ],
            ],
            'parent' => [
                [
                    'type' => 'required_if',
                    'limit' => 'isParent,parent',
                    'message' => 'The parent field is required'
                ],
                [
                    'type' => 'array',
                    'limit' => null,
                    'message' => 'The parent field must be an array'
                ],
            ],
        ];
    }
}
