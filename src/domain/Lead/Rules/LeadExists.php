<?php

namespace Domain\Lead\Rules;

use Domain\Lead\Models\Lead;
use Illuminate\Contracts\Validation\Rule;

class LeadExists implements Rule
{
    public function passes($attribute, $value): bool
    {
        return Lead::query()->where('id', $value)->exists();
    }

    public function message(): string
    {
        return 'The selected lead does not exist.';
    }
}
