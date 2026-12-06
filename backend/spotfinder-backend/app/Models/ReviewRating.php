<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewRating extends Model
{
    use HasFactory;

    protected $fillable = ['review_id', 'rating_aspect_id', 'score'];

    protected function casts(): array
    {
        return ['score' => 'integer'];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    public function aspect(): BelongsTo
    {
        return $this->belongsTo(RatingAspect::class, 'rating_aspect_id');
    }
}
