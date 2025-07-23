<?php

namespace Domain\ProjectName\Actions;

use Domain\ProjectName\Models\ProjectName;
use Domain\ProjectName\Resources\ProjectNameResources;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Support\Helper\Helper;

class ListProjectsNamesAction
{
    use Helper;

    public function execute(
        ?array $params = [],
    ): LengthAwarePaginator|Collection
    {
        $search = $params['search'] ?? null;
        $isFiltered = $params['isFiltered'] ?? false;
        $filterRestrictRoles = $params['filterRestrictRoles'] ?? null;
        $user = $params['user'] ?? null;
        $limit = $params['limit'] ?? null;


        return ProjectName::query()
            ->when($search, function (Builder $builder) use ($search) {
                return $builder->where(function (Builder $builder) use ($search) {
                    return $builder->where('name', 'LIKE', "%$search%")
                        ->orWhere('semester', 'LIKE', "%$search%")
                        ->orWhere(function (Builder $builder) use ($search) {
                            return $builder->whereHas('branch', function ($query) use ($search) {
                                $query->where('name', 'LIKE', "%$search%");
                            });
                        });
                });
            })
            ->when($isFiltered && $user->role !== $filterRestrictRoles, function (Builder $builder) use ($user) {
                return $builder->where('added_by', $user->id);
            })
            ->latest('created_at')
            ->when($this->requestTypeCheck(), function (Builder $builder) use ($limit) {
                return $builder->when($limit, function (Builder $builder) use ($limit) {
                    return $builder->limit($limit);
                })->get()->map(function ($workshopName) {
                    return ProjectNameResources::make($workshopName);
                });
            }, function (Builder $builder) use ($limit) {
                return $builder->paginate($limit ?? 10)
                    ->withQueryString()
                    ->through(function ($workshopName) {
                        return ProjectNameResources::make($workshopName);
                    });
            });
    }
}
