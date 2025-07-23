<?php

namespace Domain\Student\Actions;

use Domain\Student\Models\Student;
use Domain\Student\Resources\StudentResources;
use Illuminate\Support\Facades\Auth;
use Support\Helper\Helper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ListStudentsAction
{
    use Helper;

    public function execute(
        ?array $params = [],
    ): LengthAwarePaginator {
        $search = $params['search'] ?? null;
        $branch = $params['branch'] ?? null;
        $isAssignedTo = $params['isAssignedTo'] ?? false;

        return Student::query()
            ->when($search, function (Builder $builder) use ($search) {
                return $builder->where(function( Builder $queryBuilder) use ($search) {
                    return $queryBuilder
                        ->where('first_name', 'LIKE', "%$search%")
                        ->orWhere('last_name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%")
                        ->orWhere('student_id', 'LIKE', "%$search%")->orWhere(function (Builder $builder) use ($search) {
                            return $builder->whereHas('branch', function ($query) use ($search) {
                                $query->where('name', 'LIKE', "%$search%");
                            });
                        });
                });
            })
            ->when($isAssignedTo, function (Builder $builder) {
                return $builder->where('added_by', auth()->user()->id);
            })
            ->when($branch, function (Builder $builder) use ($branch) {
                return $builder->whereHas('branch', function (Builder $builder) use ($branch) {
                    return $builder->where('id', $branch);
                });
            })
            ->orderBy('first_name')
            ->paginate($params['limit'] ?? 10)
            ->withQueryString()
            ->through(function ($student) {
                return StudentResources::make($student);
            });
    }
}
