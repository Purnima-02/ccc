<?php

namespace Domain\ActivityLog\Requests;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonException;

class ActivityLogResources extends JsonResource
{
    /**
     * @throws JsonException
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'actionType' => $this->action_type,
            'description' => $this->description,
            'url' => $this->url,
            'modelClass' => $this->model_class,
            'modelId' => $this->model_id,
            'userAgent' => $this->user_agent,
            'ipAddress' => $this->ip_address,
            'createdAt' => formattedDateTime($this->created_at),
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'role' => $this->user->roles()->first()->name,
            ],
            'metadata' => $this->metadata ? json_decode($this->metadata, true, 512, JSON_THROW_ON_ERROR) : [],
        ];
    }
}
