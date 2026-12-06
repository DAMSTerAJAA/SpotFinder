<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Facility;
use App\Models\Place;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');
        $facilities = Facility::pluck('id', 'slug');

        $places = [
            [
                'name' => 'Kopi Senja',
                'category' => 'cafe',
                'description' => 'Cafe kecil dengan area indoor dan outdoor, cocok untuk mengerjakan tugas sore hari.',
                'address' => 'Jl. Kampus Raya No. 12',
                'area' => 'President University',
                'price_min' => 15000, 'price_max' => 35000,
                'opening_hours' => '08.00 - 22.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'ac' => 'available', 'toilet' => 'available', 'parkir' => 'available', 'area-indoor' => 'available', 'area-outdoor' => 'available', 'meja-kerja' => 'available'],
            ],
            [
                'name' => 'Kedai Literasi',
                'category' => 'ruang-belajar',
                'description' => 'Ruang baca dan kedai kopi dengan meja panjang, colokan di setiap meja, dan suasana tenang.',
                'address' => 'Jl. Mahasiswa No. 5',
                'area' => 'President University',
                'price_min' => 10000, 'price_max' => 25000,
                'opening_hours' => '09.00 - 23.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'ac' => 'available', 'toilet' => 'available', 'meja-kerja' => 'available', 'area-indoor' => 'available'],
            ],
            [
                'name' => 'Warung Nusantara',
                'category' => 'warung',
                'description' => 'Warung makan dengan menu rumahan dan harga terjangkau untuk mahasiswa.',
                'address' => 'Jl. Kampus Raya No. 44',
                'area' => 'President University',
                'price_min' => 8000, 'price_max' => 20000,
                'opening_hours' => '10.00 - 21.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'unknown', 'toilet' => 'available', 'parkir' => 'available', 'area-outdoor' => 'available', 'musholla' => 'available'],
            ],
            [
                'name' => 'Ruang Kerja 24',
                'category' => 'ruang-belajar',
                'description' => 'Coworking space sederhana yang buka 24 jam dengan paket harian.',
                'address' => 'Jl. Diponegoro No. 8',
                'area' => 'President University',
                'price_min' => 20000, 'price_max' => 50000,
                'opening_hours' => '24 jam',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'ac' => 'available', 'toilet' => 'available', 'meja-kerja' => 'available', 'area-indoor' => 'available'],
            ],
            [
                'name' => 'Teras Kopi',
                'category' => 'coffee-shop',
                'description' => 'Kedai kopi dengan teras luas dan wifi kencang, ramai saat malam.',
                'address' => 'Jl. Merdeka No. 21',
                'area' => 'President University',
                'price_min' => 12000, 'price_max' => 30000,
                'opening_hours' => '11.00 - 24.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'toilet' => 'available', 'area-outdoor' => 'available', 'parkir' => 'available'],
            ],
            [
                'name' => 'Bakso Pak Slamet',
                'category' => 'warung',
                'description' => 'Bakso dan mie ayam dengan porsi besar, favorit mahasiswa setelah kelas.',
                'address' => 'Jl. Kampus Raya No. 30',
                'area' => 'President University',
                'price_min' => 10000, 'price_max' => 18000,
                'opening_hours' => '10.00 - 20.00',
                'status' => 'active',
                'facilities' => ['toilet' => 'unavailable', 'parkir' => 'available', 'area-outdoor' => 'available'],
            ],
            [
                'name' => 'Perpustakaan Kopi',
                'category' => 'ruang-belajar',
                'description' => 'Konsep perpustakaan dengan kopi, banyak buku, dan aturan tenang.',
                'address' => 'Jl. Mahasiswa No. 17',
                'area' => 'President University',
                'price_min' => 15000, 'price_max' => 40000,
                'opening_hours' => '08.00 - 21.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'ac' => 'available', 'toilet' => 'available', 'meja-kerja' => 'available', 'area-indoor' => 'available'],
            ],
            [
                'name' => 'Nako Cafe',
                'category' => 'cafe',
                'description' => 'Cafe dengan area semi-outdoor dan menu dessert.',
                'address' => 'Jl. Melati No. 3',
                'area' => 'President University',
                'price_min' => 18000, 'price_max' => 45000,
                'opening_hours' => '10.00 - 23.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'unknown', 'ac' => 'available', 'toilet' => 'available', 'area-indoor' => 'available'],
            ],
            [
                'name' => 'Angkringan Kampus',
                'category' => 'warung',
                'description' => 'Angkringan malam dengan harga sangat terjangkau, cocok untuk ngobrol santai.',
                'address' => 'Jl. Kampus Raya No. 60',
                'area' => 'President University',
                'price_min' => 5000, 'price_max' => 15000,
                'opening_hours' => '17.00 - 01.00',
                'status' => 'active',
                'facilities' => ['area-outdoor' => 'available', 'toilet' => 'unknown', 'parkir' => 'unavailable'],
            ],
            [
                'name' => 'Studio Brew',
                'category' => 'coffee-shop',
                'description' => 'Specialty coffee dengan suasana studio, cocok untuk bekerja fokus.',
                'address' => 'Jl. Cendana No. 9',
                'area' => 'President University',
                'price_min' => 25000, 'price_max' => 60000,
                'opening_hours' => '09.00 - 22.00',
                'status' => 'active',
                'facilities' => ['wifi' => 'available', 'stop-kontak' => 'available', 'ac' => 'available', 'toilet' => 'available', 'meja-kerja' => 'available', 'area-indoor' => 'available'],
            ],
            [
                'name' => 'Mie Ayam Bu Tini',
                'category' => 'warung',
                'description' => 'Mie ayam gerobak dengan tempat duduk sederhana di pinggir jalan.',
                'address' => 'Jl. Kenanga No. 2',
                'area' => 'President University',
                'price_min' => 8000, 'price_max' => 16000,
                'opening_hours' => '10.00 - 19.00',
                'status' => 'active',
                'facilities' => ['area-outdoor' => 'available'],
            ],
            [
                'name' => 'Halaman Belakang',
                'category' => 'cafe',
                'description' => 'Cafe dengan halaman belakang dan panggung kecil untuk musik akustik.',
                'address' => 'Jl. Diponegoro No. 27',
                'area' => 'President University',
                'price_min' => 20000, 'price_max' => 50000,
                'opening_hours' => '15.00 - 23.00',
                'status' => 'inactive', // contoh tempat nonaktif: tidak muncul di pencarian publik
                'facilities' => ['wifi' => 'available', 'toilet' => 'available', 'area-outdoor' => 'available'],
            ],
        ];

        foreach ($places as $data) {
            $place = Place::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $categories[$data['category']],
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'address' => $data['address'],
                    'area' => $data['area'],
                    'price_min' => $data['price_min'],
                    'price_max' => $data['price_max'],
                    'opening_hours' => $data['opening_hours'],
                    'status' => $data['status'],
                ]
            );

            $pivot = [];
            foreach ($data['facilities'] as $slug => $status) {
                if (! isset($facilities[$slug])) {
                    continue;
                }
                $pivot[$facilities[$slug]] = ['status' => $status];
            }

            $place->facilities()->sync($pivot);
        }
    }
}
