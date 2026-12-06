<?php

namespace App\Console\Commands;

use App\Services\RatingService;
use Illuminate\Console\Command;

/**
 * Menghitung ulang cache rating (places.rating_average / reviews_count).
 * Dipakai bila data diubah di luar aplikasi (import SQL manual, perbaikan data).
 */
class RecalculateRatings extends Command
{
    protected $signature = 'spotfinder:recalculate-ratings';

    protected $description = 'Hitung ulang rating_average dan reviews_count untuk semua tempat';

    public function handle(RatingService $ratingService): int
    {
        $count = $ratingService->refreshAll();

        $this->info("Selesai: {$count} tempat dihitung ulang.");

        return self::SUCCESS;
    }
}
