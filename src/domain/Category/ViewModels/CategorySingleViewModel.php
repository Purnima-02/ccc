<?php

namespace Domain\Category\ViewModels;

use Domain\Category\Models\Category;
use Spatie\ViewModels\ViewModel;

class CategorySingleViewModel extends ViewModel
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
            'name' => $this->oldCategory->name ?? '',
            'description' => $this->oldCategory->description ?? '',
        ];
    }
}
