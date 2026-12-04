<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PassResource extends JsonResource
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
            'type' => $this->type,
            'travel_days' => $this->travel_days,
            'valid_months' => $this->valid_months,
            'destination' => new DestinationResource($this->whenLoaded('destination')),
            'prices' => PriceResource::collection($this->whenLoaded('prices')),      
        ];    
    }
}
