<?php

namespace Database\Seeders;

use App\Models\RatingAspect;
use Illuminate\Database\Seeder;

class RatingAspectSeeder extends Seeder
{
    public function run(): void
    {
        $aspects = [
            ['key' => 'price', 'name' => 'Harga', 'description' => 'Value for money dibanding harga yang dibayar', 'sort_order' => 1],
            ['key' => 'wifi', 'name' => 'WiFi', 'description' => 'Ketersediaan dan kestabilan koneksi', 'sort_order' => 2],
            ['key' => 'facility', 'name' => 'Fasilitas', 'description' => 'Stop kontak, meja, AC, toilet, dan fasilitas lain', 'sort_order' => 3],
            ['key' => 'comfort', 'name' => 'Kenyamanan', 'description' => 'Kenyamanan tempat untuk duduk dan bekerja', 'sort_order' => 4],
            ['key' => 'cleanliness', 'name' => 'Kebersihan', 'description' => 'Kebersihan tempat dan area servis', 'sort_order' => 5],
            ['key' => 'atmosphere', 'name' => 'Suasana', 'description' => 'Suasana tempat: tenang, ramai, cocok untuk siapa', 'sort_order' => 6],
        ];

        foreach ($aspects as $aspect) {
            RatingAspect::updateOrCreate(['key' => $aspect['key']], $aspect + ['is_active' => true]);
        }
    }
}
