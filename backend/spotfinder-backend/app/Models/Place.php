<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'address',
        'area',
        'price_min',
        'price_max',
        'opening_hours',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rating_average' => 'float',
            'reviews_count' => 'integer',
            'rating_updated_at' => 'datetime',
            'price_min' => 'integer',
            'price_max' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function placeFacilities(): HasMany
    {
        return $this->hasMany(PlaceFacility::class);
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'place_facilities')
            ->withPivot(['status', 'note'])
            ->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function activeReviews(): HasMany
    {
        return $this->reviews()->active();
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Urutan Home: tempat yang sudah punya rating lebih dulu, lalu rating tertinggi,
     * jumlah review terbanyak, dan nama A-Z (AGENTS.md §4 "Home sorting").
     */
    public function scopeOrderedByRating(Builder $query): Builder
    {
        return $query
            ->orderByRaw('rating_average IS NULL ASC')
            ->orderByDesc('rating_average')
            ->orderByDesc('reviews_count')
            ->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hasKnownPrice(): bool
    {
        return $this->price_min !== null;
    }
}
