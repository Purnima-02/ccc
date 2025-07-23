<?php

namespace Domain\Project\Data;


class ProjectDeleteData
{
    public function __construct(
        public string $id,
        public string $user,
    ) {
    }
}
