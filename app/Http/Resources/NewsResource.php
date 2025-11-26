<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'short_description' => $this->short_description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at?->toDateTimeString(),
            'author' => new UserResource($this->whenLoaded('author')),
            'blocks' => ContentBlockResource::collection($this->whenLoaded('blocks')),
        ];
    }
}
