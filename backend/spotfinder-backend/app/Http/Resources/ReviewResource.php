<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Guard eksplisit: daftar review publik tetap bisa mengenali pemiliknya bila ada token.
        $user = $request->user('sanctum');

        return [
            'id' => $this->id,
            'place_id' => $this->place_id,
            'place_name' => $this->whenLoaded('place', fn () => $this->place->name),
            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'rating_average' => $this->ratings->isNotEmpty() ? round($this->ratings->avg('score'), 2) : null,
            'photo_url' => $this->photoUrl($request->getSchemeAndHttpHost()),
            'photo_size' => $this->photo_size,
            'visit_time' => $this->visit_time,
            'would_return' => $this->would_return,
            'ratings' => $this->ratings->map(fn ($rating) => [
                'key' => $rating->aspect?->key,
                'name' => $rating->aspect?->name,
                'score' => $rating->score,
            ])->values(),
            'pros' => $this->points->where('type', 'pro')->pluck('content')->values(),
            'cons' => $this->points->where('type', 'con')->pluck('content')->values(),
            'comment' => $this->comment,
            'status' => $this->status,
            'is_mine' => $user !== null && $user->id === $this->user_id,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
