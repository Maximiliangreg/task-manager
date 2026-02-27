<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'taskId' => $this->task_id,
            'title' => $this->title,
            'isCompleted' => $this->is_completed,
            'priority' => $this->priority,
            'createdAt' => $this->created_at,
        ];
    }
}
