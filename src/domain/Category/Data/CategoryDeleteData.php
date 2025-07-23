<?php

namespace Domain\Category\Data;

class CategoryDeleteData
{
    public function __construct(
        public ?string $id,
        public int $user,
    ) {
    }
}
