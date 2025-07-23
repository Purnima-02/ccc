<?php

use App\Models\User;
use Domain\Category\Models\Category;
use Domain\PageSetting\Models\PageSetting;
use Domain\Student\Models\Student;
use Domain\Vacancy\Models\Vacancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (!function_exists('imageCheck')) {
    function imageCheck(
        string  $path,
        ?string $default = 'images/not_found.png'
    ): ?string {
        $storageDisk = env('DEFAULT_STORAGE', 'public');

        try {
            if ($path) {
                if (Storage::disk($storageDisk)->exists($path)) {
                    return Storage::disk($storageDisk)->url($path);
                }
                return asset($default);
            }
            return asset($default);
        } catch (Exception $e) {
            return asset($default);
        }
    }
}

if (!function_exists('slugGenerator')) {
    function slugGenerator($string): string
    {
        return Str::slug($string);
    }
}

if (!function_exists('displayPrice')) {
    function displayPrice(float|int $price): string
    {
        return 'INR ' . number_format($price, 2);
    }
}

if (!function_exists('getStringFromSlug')) {
    function getStringFromSlug(?string $slug = null): ?string
    {
        return $slug ? Str::title(str_replace('-', ' ', $slug)) : null;
    }
}

if (!function_exists('roleAbilities')) {
    function roleAbilities(): array
    {
        return [
            slugGenerator('Master') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => permissions(),
                    'my-accounts' => permissions(),
                    'notifications' => permissions(),
                    'categories' => permissions(),
                    'vacancies' => permissions(),
                    'candidates' => permissions(),
                    'branches' => permissions(),
                    'students' => permissions(),
                    'workshops' => permissions(),
                    'projects' => permissions(),
                    'leads' => permissions(),
                    'colleges' => permissions(),
                    'attendances' => permissions(),
                    'companies' => permissions(),
                    'resumes' => permissions(),
                    'roles' => permissions(),
                    'applied-candidates' => permissions(),
                    'projects-names' => permissions(),
                    'workshops-names' => permissions(),
                    'jobs' => permissions(),
                    'saved-jobs' => permissions(),
                    'countries' => permissions(),
                    'skills' => permissions(),
                    'vacancy-categories' => permissions(),
                    'applications' => permissions(),
                    'settings' => permissions(),
                    'marketing' => permissions(),
                    'terminals' => permissions(),
                ],
            ],
            slugGenerator('Admin') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'my-accounts' => excludePermissions([]),
                    'notifications' => excludePermissions([]),
                    'categories' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'vacancies' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'candidates' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'branches' => excludePermissions(['all', 'create', 'show', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'students' => excludePermissions(['all', 'create', 'show', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'workshops' => excludePermissions(['all', 'create', 'show', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'projects' => excludePermissions(['all', 'create', 'show', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'leads' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'colleges' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'attendances' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'companies' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'resumes' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'roles' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'applied-candidates' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'projects-names' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'workshops-names' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'jobs' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'saved-jobs' => excludePermissions(['all', 'index', 'store', 'create', 'update', 'show', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'countries' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'skills' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'vacancy-categories' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'applications' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'settings' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'marketing' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
            slugGenerator('Government') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'branches' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'students' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'return', 'upload', 'change', 'apply']),
                    'workshops' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move','assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'projects' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'notifications' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
            slugGenerator('Marketing') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'leads' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'colleges' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'candidates' => excludePermissions(['all', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'attendances' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'companies' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'notifications' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
            slugGenerator('Institution') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'branches' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'students' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'return', 'change', 'apply']),
                    'workshops' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'projects' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'notifications' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
            slugGenerator('Candidate') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'my-accounts' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'notifications' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'jobs' => excludePermissions(['all', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'delete']),
                    'saved-jobs' => excludePermissions(['all', 'assign', 'history', 'view', 'status', 'read', 'move', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'countries' => excludePermissions(['all', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'skills' => excludePermissions(['all', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
            slugGenerator('Company') => [
                'type' => 'web',
                'domains' => [
                    'dashboard' => excludePermissions([]),
                    'my-accounts' => excludePermissions(['all', 'fetch', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'notifications' => excludePermissions(['all', 'fetch', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'categories' => excludePermissions(['all', 'assign', 'history', 'view', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'vacancies' => excludePermissions(['all', 'fetch', 'assign', 'history', 'status', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'resumes' => excludePermissions(['all', 'assign', 'store', 'create',  'history', 'view', 'status', 'read', 'move', 'update', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'applied-candidates' => excludePermissions(['all', 'assign', 'store', 'create',  'history', 'view', 'read', 'move', 'update', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'vacancy-categories' => excludePermissions(['all', 'assign', 'history', 'view', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                    'applications' => excludePermissions(['all', 'assign', 'history', 'read', 'move', 'destroy', 'assign', 'history', 'download', 'return', 'upload', 'change', 'uploading', 'bulk', 'apply', 'delete']),
                ],
            ],
        ];
    }
}

if (!function_exists('permissions')) {
    function permissions(?array $except = []): array
    {
        $permissions = [
            'all',
            'index',
            'create',
            'store',
            'show',
            'fetch',
            'assign',
            'history',
            'view',
            'status',
            'read',
            'move',
            'update',
            'destroy',
            'delete',
            'download',
            'return',
            'upload',
            'change',
            'rules',
            'uploading',
            'bulk',
            'apply',
        ];

        if (!empty($except)) {
            return array_values(
                array_flip(
                    array_diff_key(array_flip($permissions), array_flip($except))
                )
            );
        }

        return $permissions;
    }
}

if (!function_exists('excludePermissions')) {
    function excludePermissions(array $exclusions): array
    {
        return array_diff(permissions(), $exclusions);
    }
}

if (!function_exists('domains')) {
    function domains(): array
    {
        return [
            'dashboard',
            'notifications',
            'roles',
            'users',
            'tests',
            'branches',
            'students',
            'workshops',
            'attendances',
            'leads',
            'colleges',
            'projects',
            'candidates',
            'my-accounts',
            'banners',
            'companies',
            'vacancies',
            'categories',
            'resumes',
            'jobs',
            'applied-candidates',
            'projects-names',
            'workshops-names',
            'saved-jobs',
            'countries',
            'skills',
            'vacancy-categories',
            'applications',
            'settings',
            'marketing',
            'terminals',
        ];
    }
}

if (!function_exists('menus')) {
    function menus(): array
    {
        $uniqueIdentifier = request()->user()->id ?? session()->getId();
        $cacheKey = 'menus_' . $uniqueIdentifier;

        $menuStructure = Cache::remember($cacheKey, cachingTime(), static function () {
            return [
                [
                    'name' => 'Dashboard',
                    'route' => 'admin.dashboard',
                    'params' => [],
                    'icon' => 'HomeIcon',
                    'component' => 'Dashboard',
                    'access' => checkIfRouteRestricted('dashboard', ['index']),
                    'domains' => ['dashboard'],
                    'abilities' => ['index'],
                    'children' => null,
                    'hasChildren' => false,
                ],
                [
                    'name' => 'Applications',
                    'route' => 'admin.applications.index',
                    'params' => [
                        'tab' => 'pending'
                    ],
                    'icon' => 'DatabaseIcon',
                    'component' => 'Applications',
                    'access' => checkIfRouteRestricted('applications', ['index', 'create', 'show']),
                    'domains' => ['applications'],
                    'abilities' => ['index', 'create', 'show'],
                    'children' => null,
                    'hasChildren' => false,
                ],
                [
                    'name' => 'Categories',
                    'route' => 'admin.categories.index',
                    'params' => [],
                    'icon' => 'AdjustmentsIcon',
                    'component' => 'Categories',
                    'access' => checkIfRouteRestricted('categories', ['index', 'create', 'show']),
                    'domains' => ['categories'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.categories.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Categories/Create',
                            'access' => checkIfRouteRestricted('categories', ['create', 'show']),
                            'domains' => ['categories'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.categories.index',
                            'params' => [
                                'tab' => 'pending-approval'
                            ],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Categories/Index',
                            'access' => checkIfRouteRestricted('categories', ['index']),
                            'domains' => ['categories'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Leads',
                    'route' => 'admin.leads.index',
                    'params' => [],
                    'icon' => 'ChartBarIcon',
                    'component' => 'Leads',
                    'access' => checkIfRouteRestricted('leads', ['index', 'create', 'show']),
                    'domains' => ['leads'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.leads.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Leads/Create',
                            'access' => checkIfRouteRestricted('leads', ['create', 'show']),
                            'domains' => ['leads'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.leads.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Leads/Index',
                            'access' => checkIfRouteRestricted('leads', ['index']),
                            'domains' => ['leads'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Resumes',
                    'route' => 'resumes',
                    'params' => [],
                    'icon' => 'DocumentSearchIcon',
                    'component' => 'Resumes',
                    'access' => checkIfRouteRestricted('resumes', ['index', 'show']),
                    'domains' => ['resumes'],
                    'abilities' => ['index', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Search',
                            'route' => 'admin.resumes.index',
                            'params' => [],
                            'icon' => 'SearchIcon',
                            'component' => 'Resumes/List',
                            'access' => checkIfRouteRestricted('resumes', ['index', 'show']),
                            'domains' => ['resumes'],
                            'abilities' => ['index', 'show'],
                        ],
                    ],
                ],
                [
                    'name' => 'Jobs',
                    'route' => 'jobs',
                    'params' => [],
                    'icon' => 'BriefcaseIcon',
                    'component' => 'Jobs',
                    'access' => checkIfRouteRestricted('jobs', ['index', 'show']) || checkIfRouteRestricted('saved-jobs', ['index']),
                    'domains' => ['jobs', 'saved-jobs'],
                    'abilities' => ['index', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Search',
                            'route' => 'admin.jobs.index',
                            'params' => [],
                            'icon' => 'SearchIcon',
                            'component' => 'Jobs/List',
                            'access' => checkIfRouteRestricted('jobs', ['index', 'show']),
                            'domains' => ['jobs'],
                            'abilities' => ['index', 'show'],
                        ],
                        [
                            'name' => 'Saved',
                            'route' => 'admin.saved-jobs.index',
                            'params' => [],
                            'icon' => 'BookmarkIcon',
                            'component' => 'SavedVacancies/Index',
                            'access' => checkIfRouteRestricted('saved-jobs', ['index']),
                            'domains' => ['saved-jobs'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Branches',
                    'route' => 'admin.branches.index',
                    'params' => [],
                    'icon' => 'ViewListIcon',
                    'component' => 'Branches',
                    'access' => checkIfRouteRestricted('branches', ['index', 'create', 'show']),
                    'domains' => ['branches'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.branches.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Branches/Create',
                            'access' => checkIfRouteRestricted('branches', ['create', 'show']),
                            'domains' => ['branches'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.branches.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Branches/Index',
                            'access' => checkIfRouteRestricted('branches', ['index']),
                            'domains' => ['branches'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Colleges',
                    'route' => 'colleges',
                    'params' => [],
                    'icon' => 'CollectionIcon',
                    'component' => 'Colleges',
                    'access' => checkIfRouteRestricted('colleges', ['index', 'create', 'show']),
                    'domains' => ['colleges'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.colleges.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Colleges/Create',
                            'access' => checkIfRouteRestricted('colleges', ['create', 'show']),
                            'domains' => ['colleges'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.colleges.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Colleges/Index',
                            'access' => checkIfRouteRestricted('colleges', ['index']),
                            'domains' => ['colleges'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Candidates',
                    'route' => 'candidates',
                    'params' => [],
                    'icon' => 'UserGroupIcon',
                    'component' => 'Candidates',
                    'access' => checkIfRouteRestricted('candidates', ['index', 'create', 'show']),
                    'domains' => ['candidates'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.candidates.create',
                            'params' => [
                                'tab' => 'personal-details'
                            ],
                            'icon' => 'PlusIcon',
                            'component' => 'Candidates/Create',
                            'access' => checkIfRouteRestricted('candidates', ['create', 'show']),
                            'domains' => ['candidates'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.candidates.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Candidates/Index',
                            'access' => checkIfRouteRestricted('candidates', ['index']),
                            'domains' => ['candidates'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Companies',
                    'route' => 'companies',
                    'params' => [],
                    'icon' => 'OfficeBuildingIcon',
                    'component' => 'Companies',
                    'access' => checkIfRouteRestricted('companies', ['index', 'create', 'show']),
                    'domains' => ['companies'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.companies.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Companies/Create',
                            'access' => checkIfRouteRestricted('companies', ['create', 'show']),
                            'domains' => ['companies'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.companies.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Companies/Index',
                            'access' => checkIfRouteRestricted('companies', ['index']),
                            'domains' => ['companies'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Students',
                    'route' => 'admin.students.index',
                    'params' => [],
                    'icon' => 'UserAddIcon',
                    'component' => 'Students',
                    'access' => checkIfRouteRestricted('students', ['index', 'create', 'show', 'uploading']),
                    'domains' => ['students'],
                    'abilities' => ['index', 'create', 'show', 'uploading'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.students.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Students/Create',
                            'access' => checkIfRouteRestricted('students', ['create', 'show']),
                            'domains' => ['students'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.students.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Students/Index',
                            'access' => checkIfRouteRestricted('students', ['index']),
                            'domains' => ['students'],
                            'abilities' => ['index'],
                        ],
                        [
                            'name' => 'Bulk Uploading',
                            'route' => 'admin.students.uploading',
                            'params' => [],
                            'icon' => 'UploadIcon',
                            'component' => 'Students/Uploading',
                            'access' => checkIfRouteRestricted('students', ['uploading']),
                            'domains' => ['students'],
                            'abilities' => ['uploading'],
                        ],
                    ],
                ],
                [
                    'name' => 'Workshops',
                    'route' => 'workshops',
                    'params' => [],
                    'icon' => 'FlagIcon',
                    'component' => 'Workshops',
                    'access' => checkIfRouteRestricted('workshops', ['index', 'create', 'show']),
                    'domains' => ['workshops', 'workshops-names'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.workshops.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Workshops/Create',
                            'access' => checkIfRouteRestricted('workshops', ['create', 'show']),
                            'domains' => ['workshops'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.workshops.index',
                            'params' => [
                                'period' => 'upcoming'
                            ],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Workshops/Index',
                            'access' => checkIfRouteRestricted('workshops', ['index']),
                            'domains' => ['workshops'],
                            'abilities' => ['index'],
                        ],
                        [
                            'name' => 'Workshops Names',
                            'route' => 'admin.workshops-names.index',
                            'params' => [],
                            'icon' => 'MenuAlt1Icon',
                            'component' => 'WorkshopsNames/Index',
                            'access' => checkIfRouteRestricted('workshops-names', ['index', 'create', 'show']),
                            'domains' => ['workshops-names'],
                            'abilities' => ['index', 'create', 'show'],
                        ],
                    ],
                ],
                [
                    'name' => 'Projects',
                    'route' => 'projects',
                    'params' => [],
                    'icon' => 'DocumentReportIcon',
                    'component' => 'Projects',
                    'access' => checkIfRouteRestricted('projects', ['index', 'create', 'show']),
                    'domains' => ['projects', 'projects-names'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.projects.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Projects/Create',
                            'access' => checkIfRouteRestricted('projects', ['create', 'show']),
                            'domains' => ['projects'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.projects.index',
                            'params' => [
                                'period' => 'upcoming'
                            ],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Projects/Index',
                            'access' => checkIfRouteRestricted('projects', ['index']),
                            'domains' => ['projects'],
                            'abilities' => ['index'],
                        ],
                        [
                            'name' => 'Projects Names',
                            'route' => 'admin.projects-names.index',
                            'params' => [],
                            'icon' => 'MenuAlt1Icon',
                            'component' => 'ProjectsNames/Index',
                            'access' => checkIfRouteRestricted('projects-names', ['index', 'create', 'show']),
                            'domains' => ['projects-names'],
                            'abilities' => ['index', 'create', 'show'],
                        ],
                    ],
                ],
                [
                    'name' => 'Post a Job',
                    'route' => 'vacancies',
                    'params' => [],
                    'icon' => 'ViewGridAddIcon',
                    'component' => 'Vacancies',
                    'access' => checkIfRouteRestricted('vacancies', ['index', 'create', 'show']),
                    'domains' => ['vacancies'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.vacancies.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Vacancies/Create',
                            'access' => checkIfRouteRestricted('vacancies', ['create', 'show']),
                            'domains' => ['vacancies'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.vacancies.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Vacancies/Index',
                            'access' => checkIfRouteRestricted('vacancies', ['index']),
                            'domains' => ['vacancies'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Roles',
                    'route' => 'admin.roles.index',
                    'params' => [],
                    'icon' => 'SwitchHorizontalIcon',
                    'component' => 'Roles',
                    'access' => checkIfRouteRestricted('roles', ['index', 'create', 'show']),
                    'domains' => ['roles'],
                    'abilities' => ['index', 'create', 'show'],
                    'children' => null,
                    'hasChildren' => false,
                ],
                [
                    'name' => 'Marketing Users',
                    'route' => 'admin.marketing.index',
                    'params' => [],
                    'icon' => 'TrendingUpIcon',
                    'component' => 'Marketing',
                    'access' => checkIfRouteRestricted('marketing', ['index', 'create', 'show']),
                    'domains' => ['marketing'],
                    'abilities' => ['index', 'create', 'show'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Add',
                            'route' => 'admin.marketing.create',
                            'params' => [],
                            'icon' => 'PlusIcon',
                            'component' => 'Marketing/Create',
                            'access' => checkIfRouteRestricted('marketing', ['create', 'show']),
                            'domains' => ['marketing'],
                            'abilities' => ['create', 'show'],
                        ],
                        [
                            'name' => 'Manage',
                            'route' => 'admin.marketing.index',
                            'params' => [],
                            'icon' => 'DocumentSearchIcon',
                            'component' => 'Marketing/Index',
                            'access' => checkIfRouteRestricted('marketing', ['index']),
                            'domains' => ['marketing'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Settings',
                    'route' => 'admin.settings.index',
                    'params' => [],
                    'icon' => 'CogIcon',
                    'component' => 'settings',
                    'access' => checkIfRouteRestricted('settings', ['index']),
                    'domains' => ['settings'],
                    'abilities' => ['index'],
                    'hasChildren' => true,
                    'children' => [
                        [
                            'name' => 'Activity Logs',
                            'route' => 'admin.settings.index',
                            'params' => [
                                'tab' => 'activity-logs'
                            ],
                            'icon' => 'CursorClickIcon',
                            'component' => 'Settings/Index',
                            'access' => checkIfRouteRestricted('settings', ['index']),
                            'domains' => ['settings'],
                            'abilities' => ['index'],
                        ],
                    ],
                ],
                [
                    'name' => 'Terminal',
                    'route' => 'admin.terminals.index',
                    'params' => [],
                    'icon' => 'TerminalIcon',
                    'component' => 'terminals',
                    'access' => checkIfRouteRestricted('terminals', ['index']),
                    'domains' => ['terminals'],
                    'abilities' => ['index'],
                    'hasChildren' => false,
                    'children' => [],
                ],
            ];
        });

        return calculateActiveStatus($menuStructure);
    }
}

if (!function_exists('calculateActiveStatus')) {
    function calculateActiveStatus(array $menuItems): array
    {
        foreach ($menuItems as &$item) {
            $item['isActive'] = activeMenu($item['domains'], $item['abilities'], $item['params'] ?? []);

            if (!empty($item['children']) && is_array($item['children'])) {
                $item['children'] = calculateActiveStatus($item['children']);
            }
        }

        return $menuItems;
    }
}

if (!function_exists('activeMenu')) {
    function activeMenu(?array $domains, ?array $abilities = [], ?array $params = []): bool
    {
        $parts = explode('.', Route::currentRouteName());

        if (count($parts) < 2) {
            return false;
        }

        if (!in_array($parts[count($parts) - 2], $domains, true)) {
            return false;
        }

        if (!empty($abilities) && !in_array(end($parts), $abilities, true)) {
            return false;
        }

        $allParams = array_merge(request()->route()?->parameters() ?? [], request()->query());

        return empty(array_diff_assoc($params, $allParams));
    }
}

if (!function_exists('checkIfRouteRestricted')) {
    function checkIfRouteRestricted(?string $domain, ?array $abilities = []): bool
    {
//        dd(
//            auth()->user()->roles()->first()->name,
//            getUserAssignedUniqueDomains(conditionedDomain: 'students')->get('abilities'),
//            !empty(Arr::where(['uploading'], static fn($value) => in_array($value, getUserAssignedUniqueDomains(conditionedDomain: 'students')->get('abilities'), true)))
//        );
        return in_array($domain, array_values(
            getUserAssignedUniqueDomains()->get('domains')
        ), true) && !empty(Arr::where($abilities, static fn($value) => in_array($value, getUserAssignedUniqueDomains(conditionedDomain: $domain)->get('abilities'), true)));
    }
}

if (!function_exists('getUserAssignedUniqueDomains')) {
    function getUserAssignedUniqueDomains(
        ?string $column = 'domain',
        $user = null,
        ?string $abilityColumn = 'ability',
        ?string $conditionedDomain = null,
    ): Collection
    {
        $user = $user ?: auth()->user();

        $domains = $user ? $user->permissions->pluck($column)->unique()->values()->toArray() : [];
        $abilities = $user ? $user->permissions->when($conditionedDomain, function ($query) use ($conditionedDomain) {
            return $query->where('domain', $conditionedDomain);
        })->pluck($abilityColumn)->unique()->values()->toArray() : [];

        return collect([
            'domains' => $domains,
            'abilities' => $abilities,
        ]);
    }
}

if (!function_exists('findUserById')) {
    function findUserById(int $id)
    {
        return User::withTrashed()->where('id', $id)->first();
    }
}

if (!function_exists('findUserByUsername')) {
    function findUserByUsername(?string $username = 'careerconnect@admin.com')
    {
        return User::where('username', $username)->first();
    }
}

if (!function_exists('findVacancyById')) {
    function findVacancyById(string $id)
    {
        return Vacancy::withTrashed()->where('id', $id)->first();
    }
}

if (!function_exists('findCategoryById')) {
    function findCategoryById(string $id)
    {
        return Category::withTrashed()->where('id', $id)->first();
    }
}

if (!function_exists('updateFolderPermissions')) {
    function updateFolderPermissions($path): void
    {
        $directories = File::directories($path);

        foreach ($directories as $directory) {
            File::chmod($directory, 0777);
            updateFolderPermissions($directory);
        }
    }
}

if (!function_exists('domainStates')) {
    function domainStates(?string $domain = 'register'): bool|int|string
    {
        $domains = [
            'register' => 'register',
            'created' => 'created',
            'accepted' => 'accepted',
            'pending' => 'pending',
            're-scheduled' => 're-scheduled',
            'approved' => 'approved',
            'completed' => 'completed',
            'delivered' => 'delivered',
            'rejected' => 'rejected',
            'subscribed' => 'subscribed',
            'updated' => 'updated',
            'canceled' => 'canceled',
            'payment' => 'payment',
            'assigned' => 'assigned',
            'allocated' => 'allocated',
            'called' => 'called',
        ];

        return array_search($domain, $domains, true);
    }
}

if (!function_exists('notificationStates')) {
    function notificationStates(?string $state = 'push'): bool|int|string
    {
        $states = [
            'general' => 'general',
            'offer' => 'offer',
            'push' => 'push',
            'call' => 'call',
        ];

        return array_search($state, $states, true);
    }
}

if (!function_exists('folderTypes')) {
    function folderTypes(): Collection
    {
        return collect(['thumbnail', 'medium']);
//        return collect(['thumbnail', 'large', 'medium']);
    }
}

if (!function_exists('formattedDateTime')) {
    function formattedDateTime($date, ?string $format = 'Y-m-d H:i A'): ?string
    {
        return $date ? Carbon::parse($date)->format($format) : null;
    }
}

if (!function_exists('pageSetting')) {
    function pageSetting(?string $type = 'about'): Model|Builder|null
    {
        return PageSetting::query()->where('type', $type)->first();
    }
}

if (!function_exists('manageSession')) {
    function manageSession()
    {
        $role = request()->get('role');

        session()->forget('selectedRole');
        session(['selectedRole' => $role]);

        return $role;
    }
}

if (!function_exists('calculateAge')) {
    function calculateAge(string $dob): int
    {
        return Carbon::parse($dob)->age;
    }
}

if (!function_exists('generateStdNumber')) {
    function generateStdNumber(): string
    {
        $prefix = 'STD';
        $latest = Student::query()->latest('student_id')
            ->value('student_id');

        $newNumber = $latest
            ? ((int) str_replace($prefix, '', $latest)) + 1
            : 1;

        return $prefix . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('candidateTabs')) {
    function candidateTabs(?string $tab = 'personal-details'): string
    {
        $tabs = [
            'personal-details' => 'professional-information',
            'professional-information' => 'educational-background',
            'educational-background' => 'work-experiences',
            'work-experiences' => 'skill-and-certificates',
            'skill-and-certificates' => 'resume-and-portfolio',
            'resume-and-portfolio' => 'job-preferences',
            'job-preferences' => 'additional-information',
            'additional-information' => 'personal-details',
        ];

        return $tabs[$tab] ?? '';
    }
}

if(!function_exists('getTabNameFromStep')) {
    function getTabNameFromStep(string $step): string
    {
        $tabMapping = [
            'one' => 'personal-details',
            'two' => 'professional-information',
            'three' => 'educational-background',
            'four' => 'work-experiences',
            'five' => 'skill-and-certificates',
            'six' => 'resume-and-portfolio',
            'seven' => 'job-preferences',
            'eight' => 'additional-information',
        ];

        return $tabMapping[$step] ?? 'personal-details';
    }
}

if(!function_exists('getUserRole')) {
    function getUserRole($user): ?string
    {
        return $user ? $user->roles()->first()->name : null;
    }
}


if(!function_exists('addHyphenBetweenNumbers')) {
    function addHyphenBetweenNumbers(?string $string): array|string|null
    {
        return preg_replace('/(\d+)\s+(\d+)/', '$1-$2', $string);
    }
}


if(!function_exists('datePostedValue')) {
    function datePostedValue(?string $string): array|string|null
    {
        $now = Carbon::now();

        return match ($string) {
            '1-hr-ago' => $now->subHour()->toDateTimeString(),
            '24-hr-ago' => $now->subDay()->toDateTimeString(),
            '1-week-ago' => $now->subWeek()->toDateTimeString(),
            '1-month-ago' => $now->subMonth()->toDateTimeString(),
            '3-months-ago' => $now->subMonths(3)->toDateTimeString(),
            '6-months-ago' => $now->subMonths(6)->toDateTimeString(),
            '1-year-ago' => $now->subYear()->toDateTimeString(),
            default => null,
        };
    }
}


if(!function_exists('getCurrentRole')) {
    function getCurrentRole($user = null)
    {
        return $user ? $user->roles()->first() : auth()->user()->roles()->first();
    }
}


if(!function_exists('cachingTime')) {
    function cachingTime(): Carbon
    {
        return now()->addMinutes(30);
    }
}