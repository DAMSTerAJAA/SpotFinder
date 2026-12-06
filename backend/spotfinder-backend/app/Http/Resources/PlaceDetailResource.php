<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceDetailResource extends JsonResource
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
            'description' => $this->description,
            'address' => $this->address,
            'area' => $this->area,
            'price_min' => $this->price_min,
            'price_max' => $this->price_max,
            'opening_hours' => $this->opening_hours,
            'rating_average' => $this->rating_average,
            'reviews_count' => (int) $this->reviews_count,
            'image_url' => null,
            'facilities' => $this->placeFacilities->map(fn ($pf) => [
                'key' => $pf->facility?->slug,
                'name' => $pf->facility?->name,
                // "unknown" tidak boleh ditampilkan sebagai "tidak tersedia".
                'status' => $pf->status,
                'note' => $pf->note,
            ])->values(),
            'aspect_scores' => $this->aspect_scores ?? [],
            'summary' => $this->review_summary ?? ['pros' => [], 'cons' => []],
            'is_favorite' => (bool) ($this->is_favorite ?? false),
        ];
    }
}
