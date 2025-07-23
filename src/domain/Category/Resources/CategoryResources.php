<?php

namespace Domain\Category\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResources extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'isParent' => (bool)$this->parent_id,
            'parent' => [
                'id' => $this->parent_id ? $this->parent->id : null,
                'title' => $this->parent_id ? $this->parent->title : null,
            ],
            'isActive' => $this->is_active,
            'isApproved' => $this->is_approved,
            'lastAccessedBy' => $this->modifiedBy->name,
            'addedBy' => [
                'id' => $this->addedBy->id,
                'name' => $this->addedBy->name,
            ],
        ];
    }
}