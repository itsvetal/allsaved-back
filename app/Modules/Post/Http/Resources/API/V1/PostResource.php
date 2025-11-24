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
            'userId' => $this->resource->user()->id,
            'title' => $this->resource->title,
            'content' => $this->resource->content,
            'thumbnail' => $this->resource->thumbnail ? asset('/storage', $this->resource->thumbnail) : ''
        ];
    }
}
