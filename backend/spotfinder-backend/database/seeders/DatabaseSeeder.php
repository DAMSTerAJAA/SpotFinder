<?php

namespace Database\Seeders;

use App\Services\RatingService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RatingAspectSeeder::class,
            CategorySeeder::class,
            FacilitySeeder::class,
            UserSeeder::class,
            PlaceSeeder::class,
            ReviewSeeder::class,
        ]);

        // Pastikan cache rating konsisten dengan data yang baru dibuat.
        app(RatingService::class)->refreshAll();
    }
}
