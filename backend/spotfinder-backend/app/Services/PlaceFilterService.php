<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Database\Eloquent\Builder;

class PlaceFilterService
{
    /**
     * @param  array{q?: string|null, category?: string|null, price_min?: int|null, price_max?: int|null, facilities?: array<int,string>, sort?: string|null}  $filters
     */
    public function query(array $filters): Builder
    {
        $query = Place::query()->active()->with(['category', 'placeFacilities.facility']);

        if (! empty($filters['q'])) {
            $term = '%' . $filters['q'] . '%';
            $query->where(function (Builder $inner) use ($term) {
                $inner->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('address', 'like', $term);
            });
        }

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $filters['category']));
        }

        if (isset($filters['price_min']) && $filters['price_min'] !== null) {
            $query->where('price_max', '>=', (int) $filters['price_min']);
        }

        if (isset($filters['price_max']) && $filters['price_max'] !== null) {
            $query->where('price_min', '<=', (int) $filters['price_max']);
        }

        // Filter fasilitas: hanya yang berstatus "available".
        if (! empty($filters['facilities'])) {
            foreach ($filters['facilities'] as $facilitySlug) {
                $query->whereHas('placeFacilities', function (Builder $q) use ($facilitySlug) {
                    $q->where('status', 'available')
                        ->whereHas('facility', fn (Builder $f) => $f->where('slug', $facilitySlug));
                });
            }
        }

        return $this->applySort($query, $filters['sort'] ?? null);
    }

    private function applySort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderByRaw('price_min IS NULL ASC')->orderBy('price_min'),
            'price_desc' => $query->orderByDesc('price_min'),
            'name_asc' => $query->orderBy('name'),
            'rating_asc' => $query->orderByRaw('rating_average IS NULL ASC')->orderBy('rating_average'),
            default => $query->orderedByRating(),
        };
    }
}
