<?php

namespace Domain\WorkshopName\Actions;

use Domain\WorkshopName\Models\WorkshopName;
use Domain\WorkshopName\Resources\WorkshopNameResources;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Support\Helper\Helper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ListWorkshopsNamesAction
{
    use Helper;

    public function execute(
        ?array $params = [],
    ): LengthAwarePaginator|Collection {
        $search = $params['search'] ?? null;
        $isFiltered = $params['isFiltered'] ?? false;
        $filterRestrictRoles = $params['filterRestrictRoles'] ?? null;
        $user = $params['user'] ?? null;
        $limit = $params['limit'] ?? null;


        return WorkshopName::query()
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
                    return WorkshopNameResources::make($workshopName);
                });
            }, function (Builder $builder) use ($limit) {
                return $builder->paginate($limit ?? 10)
                    ->withQueryString()
                    ->through(function ($workshopName) {
                        return WorkshopNameResources::make($workshopName);
                    });
            });
    }
}
