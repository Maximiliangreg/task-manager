<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'canBeCompleted' => $this->canBeMarkedAsDone(),
            'createdAt' => $this->created_at,
            'items' => ItemResource::collection($this->whenLoaded('items')),
            'itemsCount' => $this->items()->count(),
            'completedItemsCount' => $this->items()->where('is_completed', true)->count(),
        ];
    }
}
