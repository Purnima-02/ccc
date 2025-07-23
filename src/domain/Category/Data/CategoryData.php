<?php

namespace Domain\Category\Data;

class CategoryData
{
    public function __construct(
        public ?string $id,
        public string $title,
        public bool $isParent,
        public ?array $parent,
    ) {
    }
}
