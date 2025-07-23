<?php

namespace Domain\Category\Actions;

use Domain\Category\Data\CategoryData;
use Domain\Category\Models\Category;
use Illuminate\Support\Facades\Auth;
use Support\Helper\Helper;

class StoreCategoryAction
{
    use Helper;

    public function execute(
        CategoryData $categoryData,
        Category $category = new Category()
    ): Category {
        $category->forceFill([
            'title' => $categoryData->title,
            'modified_by' => Auth::user()->id,
            'parent_id' => !$categoryData->isParent ? $categoryData->parent['value'] : null,
            'added_by' => $category->added_by ?? Auth::user()->id,
            'is_approved' => !(getCurrentRole()->name === 'company'),
        ]);

        $category->save();

        $category->refresh();

        return $category;
    }
}
