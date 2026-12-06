<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_HIDDEN = 'hidden';

    protected $fillable = [
        'user_id',
        'place_id',
        'comment',
        'photo_path',
        'photo_size',
        'visit_time',
        'would_return',
        'status',
        'moderated_by',
        'moderation_reason',
        'moderated_at',
    ];

    protected function casts(): array
    {
        return [
            'moderated_at' => 'datetime',
            'photo_size' => 'integer',
            'would_return' => 'boolean',
        ];
    }

    /**
     * URL publik foto review.
     *
     * Host diambil dari request aktif (10.0.2.2 saat diakses emulator, 127.0.0.1
     * saat diakses browser) supaya gambar tetap bisa dimuat di kedua konteks.
     */
    public function photoUrl(?string $host = null): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        $base = $host ?: rtrim((string) config('app.url'), '/');

        return $base . '/storage/' . ltrim($this->photo_path, '/');
    }

    public function hasPhoto(): bool
    {
        return (bool) $this->photo_path;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ReviewRating::class);
    }

    public function points(): HasMany
    {
        return $this->hasMany(ReviewPoint::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Review yang tampil ke publik dan ikut perhitungan rating.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeHidden(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_HIDDEN);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->deleted_at === null;
    }

    public function averageScore(): ?float
    {
        $rated = $this->ratings;
        if ($rated->isEmpty()) {
            return null;
        }

        return round($rated->avg('score'), 2);
    }
}
