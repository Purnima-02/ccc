<?php

namespace Domain\Project\Controllers\API;

use App\Http\Controllers\Controller;
use Domain\Global\Actions\DestroyModelAction;
use Domain\Project\Actions\ListProjectsAction;
use Domain\Project\Actions\StoreProjectAction;
use Domain\Project\Models\Project;
use Domain\Project\Requests\ProjectDeleteRequest;
use Domain\Project\Requests\ProjectRequest;
use Domain\Project\Resources\ProjectResources;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Support\Helper\Helper;
use Throwable;

class ProjectController extends Controller
{
    use Helper;

    public function index(
        ListProjectsAction $listProjectsAction
    ): JsonResponse
    {
        $params = [
            'limit' => request()->has('limit') ? request()->get('limit') : 10,
            'search' => request()->has('search') ? request()->get('search') : null,
            'type' => request()->has('type') ? request()->get('type') : null,
            'isAssignedTo' => !in_array(getCurrentRole()->name, ['admin', 'master', 'super-admin'], true),
        ];

        return response()->json([
            'status' => true,
            'message' => 'Successfully fetched projects',
            'projects' => $listProjectsAction->execute($params),
        ]);
    }

    public function show(): JsonResponse
    {
        if (!request()->has('id')) {
            return response()->json([
                'status' => false,
                'message' => 'Please provide the id parameter',
            ]);
        }

        $projectt = Project::where('id', request()->get('id'))->first();

        if (!$projectt) {
            return response()->json([
                'status' => false,
                'message' => 'Project not Found',
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Successfully fetched project',
            'project' => ProjectResources::make($projectt),
        ]);
    }

    public function store(
        ProjectRequest $projecttRequest,
        StoreProjectAction $storeProjectAction,
    ): JsonResponse {
        try {
            DB::beginTransaction();

            $projectt = $storeProjectAction->execute(
                $projecttRequest->data(),
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Project Saved',
                'project' => ProjectResources::make($projectt),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }

    public function update(
        ProjectRequest $projecttRequest,
        StoreProjectAction $storeProjectAction,
    ): JsonResponse {
        try {
            DB::beginTransaction();

            $projectt = Project::where('id', $projecttRequest->data()->id)->first();

            $updatedProject = $storeProjectAction->execute(
                $projecttRequest->data(),
                $projectt
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Project Updated',
                'project' => ProjectResources::make($updatedProject),
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }

    public function destroy(
        ProjectDeleteRequest $projectDeleteRequest,
        DestroyModelAction $destroyModelAction
    ): JsonResponse
    {
        try {
            DB::beginTransaction();

            $destroyModelAction->execute(Project::where('id', $projectDeleteRequest->data()->id)->first());

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Project Deleted',
            ]);
        }  catch (Throwable $e) {
            DB::rollBack();

            return $this->throwable($e);
        }
    }
}
