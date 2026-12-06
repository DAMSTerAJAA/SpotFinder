<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon'];

    public function placeFacilities(): HasMany
    {
        return $this->hasMany(PlaceFacility::class);
    }

    public function places(): BelongsToMany
    {
        return $this->belongsToMany(Place::class, 'place_facilities')
            ->withPivot(['status', 'note'])
            ->withTimestamps();
    }
}
