<?php

namespace App\Modules\Post\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'userId' => $this->resource->user_id,
            'title' => $this->resource->title,
            'content' => $this->resource->content,
            'thumbnail' => asset('storage/thumbnails/' . $this->resource->thumbnail) ?? ''
        ];
    }
}
