<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cafe', 'description' => 'Tempat ngopi dan berkumpul'],
            ['name' => 'Coffee Shop', 'description' => 'Kedai kopi dengan ruang duduk'],
            ['name' => 'Restoran', 'description' => 'Tempat makan dengan menu utama'],
            ['name' => 'Warung', 'description' => 'Warung makan harga terjangkau'],
            ['name' => 'Ruang Belajar', 'description' => 'Tempat yang mendukung belajar dan bekerja'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                $category + ['slug' => Str::slug($category['name'])]
            );
        }
    }
}
