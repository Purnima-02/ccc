<?php

namespace Domain\Lead\Data;

class LeadDeleteData
{
    public function __construct(
        public ?string $id,
        public int $user,
    ) {
    }
}
