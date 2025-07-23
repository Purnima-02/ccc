<?php

namespace Domain\Branch\Actions;

use Domain\Branch\Data\BranchData;
use Domain\Branch\Models\Branch;
use Illuminate\Support\Facades\Auth;
use JsonException;
use Support\Helper\Helper;

class StoreBranchAction
{
    use Helper;

    /**
     * @throws JsonException
     */
    public function execute(
        BranchData $branchData,
        Branch $branch = new Branch()
    ): Branch {

        $isNewBranch = !$branch->exists;

        $branch->forceFill([
            'name' => $branchData->name,
            'description' => $branchData->description,
            'modified_by' => Auth::user()->id,
            'added_by' => $branch->added_by ?? Auth::user()->id,
        ]);

        $branch->save();

        $branch->refresh();

        return $branch;
    }
}
