<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewPoint extends Model
{
    use HasFactory;

    public const TYPE_PRO = 'pro';
    public const TYPE_CON = 'con';

    protected $fillable = ['review_id', 'type', 'content'];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }
}
