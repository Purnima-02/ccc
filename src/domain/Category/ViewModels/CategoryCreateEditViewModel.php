<?php

namespace Domain\Category\ViewModels;

use Domain\Category\Actions\ListCategoriesAction;
use Domain\Category\Models\Category;
use Illuminate\Support\Collection;
use Spatie\ViewModels\ViewModel;

class CategoryCreateEditViewModel extends ViewModel
{
    public function __construct(
        public ?Category $oldCategory = null
    )
    {
    }

    public function category(): array
    {
        return [
            'id' => $this->oldCategory?->id,
            'slug' => $this->oldCategory->slug ?? '',
            'title' => $this->oldCategory->title ?? '',
            'parent' => [
                'value' => $this->oldCategory?->parent_id ?? null,
                'label' => $this->oldCategory ? ($this->oldCategory->parent_id ? findCategoryById($this->oldCategory->parent_id)->title : null) : null,
            ],
            'isParent' => $this->oldCategory ? ($this->oldCategory->parent_id ? 'child' : 'parent') : 'parent',
        ];
    }
    public function parentCategories(): Collection
    {
        return (new ListCategoriesAction())->execute([
            'type' => 'parent'
        ], false);
    }
}
