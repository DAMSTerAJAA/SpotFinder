<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'WiFi', 'icon' => 'wifi'],
            ['name' => 'Stop Kontak', 'icon' => 'power'],
            ['name' => 'AC', 'icon' => 'ac'],
            ['name' => 'Toilet', 'icon' => 'toilet'],
            ['name' => 'Parkir', 'icon' => 'parking'],
            ['name' => 'Area Indoor', 'icon' => 'indoor'],
            ['name' => 'Area Outdoor', 'icon' => 'outdoor'],
            ['name' => 'Meja Kerja', 'icon' => 'desk'],
            ['name' => 'Musholla', 'icon' => 'prayer'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => Str::slug($facility['name'])],
                $facility + ['slug' => Str::slug($facility['name'])]
            );
        }
    }
}
