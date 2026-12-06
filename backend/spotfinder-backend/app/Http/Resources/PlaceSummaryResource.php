<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
                'slug' => $this->category?->slug,
            ],
            'address' => $this->address,
            'area' => $this->area,
            'price_min' => $this->price_min,
            'price_max' => $this->price_max,
            'opening_hours' => $this->opening_hours,
            'rating_average' => $this->rating_average,
            'reviews_count' => (int) $this->reviews_count,
            'image_url' => null, // foto ditunda; Android memakai placeholder (AGENTS.md §4)
            'facilities' => $this->whenLoaded('placeFacilities', function () {
                return $this->placeFacilities
                    ->where('status', 'available')
                    ->take(3)
                    ->map(fn ($pf) => [
                        'key' => $pf->facility?->slug,
                        'name' => $pf->facility?->name,
                    ])->values();
            }),
        ];
    }
}
