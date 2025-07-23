<?php

namespace Domain\SavedVacancy\Models;

use Support\Database\Model;

class SavedVacancy extends Model
{
    protected $table = 'saved_vacancies';

    protected $fillable = [
        'vacancy_id',
        'candidate_id',
    ];

    public function fileColumnNames(): array
    {
        return [];
    }
}
