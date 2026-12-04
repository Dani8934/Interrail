<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'flag_path' => $this->flag_path,
            'price_category' => $this->price_category,
            'description' => $this->description,
            'image_path' => $this->image_path,
            'passes' => PassResource::collection($this->whenLoaded('passes')),
        ];
    }
}
