<?php

namespace Domain\Project\ViewModels;

use Domain\Project\Actions\ListProjectsAction;
use Domain\Project\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Spatie\ViewModels\ViewModel;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectViewModel extends ViewModel
{
    public function __construct(
        public int $perPage,
        public ?Project $project = null
    ) {
    }

    public function projects(): LengthAwarePaginator
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'type' => request()->has('type') ? request()->get('type') : null,
            'isUpcoming' => !request()->has('period') || request()->get('period') === 'upcoming',
            'isAssignedTo' => !in_array(getCurrentRole()->name, ['admin', 'master', 'super-admin'], true),
        ];

        return (new ListProjectsAction())->execute($params);
    }


    public function types(): Collection
    {
        $currentRouteName = Route::currentRouteName();

        $types = collect([
            [
                'value' => 'all',
                'label' => 'All Types',
            ],
            [
                'label' => 'Mini',
                'value' => 'mini',
            ],
            [
                'label' => 'Academic',
                'value' => 'academic',
            ],
        ]);

        if ($currentRouteName !== 'admin.projects.index') {
            $types = $types->filter(function ($type) {
                return $type['value'] !== 'all';
            })->values();
        }

        return $types;
    }
}
