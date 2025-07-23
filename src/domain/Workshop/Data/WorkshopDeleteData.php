<?php

namespace Domain\Workshop\Data;

use Illuminate\Http\UploadedFile;

class WorkshopDeleteData
{
    public function __construct(
        public string $id,
        public string $user,
    ) {
    }
}
