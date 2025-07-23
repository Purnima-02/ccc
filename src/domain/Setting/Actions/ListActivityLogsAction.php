<?php

namespace Domain\Setting\Actions;

use Domain\ActivityLog\Models\ActivityLog;
use Domain\ActivityLog\Requests\ActivityLogResources;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Support\Helper\Helper;

class ListActivityLogsAction
{
    use Helper;

    public function execute(
        ?array $params = [],
    ): LengthAwarePaginator {
        $search = $params['search'] ?? null;

        return ActivityLog::query()
            ->when($search, function (Builder $builder) use ($search) {
                return $builder->where(function (Builder $builder) use ($search) {
                    return $builder->where('action_type', 'LIKE', "%$search%")
                        ->orWhere('description', 'LIKE', "%$search%")
                        ->orWhere('url', 'LIKE', "%$search%")
                        ->orWhere('model_class', 'LIKE', "%$search%")
                        ->orWhere('model_id', 'LIKE', "%$search%")
                        ->orWhere('user_agent', 'LIKE', "%$search%")
                        ->orWhere('ip_address', 'LIKE', "%$search%")
                        ->orWhereHas('user', function (Builder $builder) use ($search) {
                            return $builder->where('name', 'LIKE', "%$search%")
                                ->orWhere('email', 'LIKE', "%$search%")
                                ->orWhere('phone', 'LIKE', "%$search%");
                        });
                });
            })
            ->latest('created_at')
            ->paginate($params['limit'] ?? 10)
            ->withQueryString()
            ->through(function ($project) {
                return ActivityLogResources::make($project);
            });
    }
}
