<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookmarkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'song' => [
                'id' => $this->song->id,
                'number' => $this->song->number,
                'title' => $this->song->title,
                'category' => $this->song->category->name,
            ],
            'notes' => $this->notes,
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
