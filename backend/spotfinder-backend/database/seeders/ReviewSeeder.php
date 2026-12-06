<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\RatingAspect;
use App\Models\Review;
use App\Models\ReviewPoint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', User::ROLE_USER)->get()->keyBy('email');
        $places = Place::pluck('id', 'slug');
        $aspects = RatingAspect::pluck('id', 'key');

        $reviews = [
            ['place' => 'kopi-senja', 'user' => 'rani@example.test', 'ratings' => ['price' => 4, 'wifi' => 5, 'facility' => 4, 'comfort' => 5, 'cleanliness' => 4, 'atmosphere' => 5], 'comment' => 'WiFi stabil dan banyak colokan. Cocok untuk kerja sampai malam.', 'pros' => ['WiFi stabil', 'Banyak stop kontak'], 'cons' => ['Cukup ramai saat sore']],
            ['place' => 'kopi-senja', 'user' => 'budi@example.test', 'ratings' => ['price' => 3, 'wifi' => 4, 'comfort' => 4], 'comment' => 'Harga sedikit di atas rata-rata tapi tempatnya nyaman.', 'pros' => ['Tempat nyaman'], 'cons' => ['Harga agak mahal']],
            ['place' => 'kopi-senja', 'user' => 'sinta@example.test', 'ratings' => ['atmosphere' => 4, 'cleanliness' => 5, 'wifi' => 4], 'comment' => 'Bersih dan wanginya enak, colokan cukup banyak.', 'pros' => ['Bersih'], 'cons' => []],
            ['place' => 'kedai-literasi', 'user' => 'rani@example.test', 'ratings' => ['price' => 5, 'wifi' => 4, 'facility' => 5, 'comfort' => 5, 'cleanliness' => 4, 'atmosphere' => 5], 'comment' => 'Tempat terbaik untuk belajar. Tenang dan meja panjangnya lega.', 'pros' => ['Tenang untuk belajar', 'Meja luas', 'Colokan di tiap meja'], 'cons' => ['Sering penuh saat ujian']],
            ['place' => 'kedai-literasi', 'user' => 'dimas@example.test', 'ratings' => ['wifi' => 3, 'comfort' => 4, 'atmosphere' => 4], 'comment' => 'Suasana enak, tapi WiFi agak lambat saat ramai.', 'pros' => ['Suasana tenang'], 'cons' => ['WiFi lambat saat ramai']],
            ['place' => 'ruang-kerja-24', 'user' => 'budi@example.test', 'ratings' => ['price' => 3, 'wifi' => 5, 'facility' => 5, 'comfort' => 5], 'comment' => 'Buka 24 jam, cocok untuk kejar deadline.', 'pros' => ['Buka 24 jam', 'WiFi cepat'], 'cons' => ['Harga paket harian lumayan']],
            ['place' => 'ruang-kerja-24', 'user' => 'yuni@example.test', 'ratings' => ['wifi' => 5, 'comfort' => 4, 'cleanliness' => 4, 'atmosphere' => 3], 'comment' => 'Fasilitas lengkap, suasananya agak kaku karena banyak yang kerja.', 'pros' => ['Fasilitas lengkap'], 'cons' => ['Suasana kaku']],
            ['place' => 'teras-kopi', 'user' => 'sinta@example.test', 'ratings' => ['price' => 4, 'wifi' => 4, 'atmosphere' => 5], 'comment' => 'Enak buat ngobrol malam, wifinya lumayan.', 'pros' => ['Suasana malam enak'], 'cons' => ['Agak bising']],
            ['place' => 'bakso-pak-slamet', 'user' => 'dimas@example.test', 'ratings' => ['price' => 5, 'cleanliness' => 3], 'comment' => 'Murah dan porsi besar. Toiletnya kurang terawat.', 'pros' => ['Murah', 'Porsi besar'], 'cons' => ['Toilet kurang bersih']],
            ['place' => 'perpustakaan-kopi', 'user' => 'yuni@example.test', 'ratings' => ['price' => 4, 'wifi' => 5, 'facility' => 4, 'comfort' => 5, 'atmosphere' => 5], 'comment' => 'Tenang, banyak buku, dan kopinya enak.', 'pros' => ['Tenang'], 'cons' => []],
            ['place' => 'studio-brew', 'user' => 'rani@example.test', 'ratings' => ['price' => 2, 'wifi' => 5, 'facility' => 5, 'comfort' => 5, 'cleanliness' => 5], 'comment' => 'Kualitas bagus tapi memang mahal.', 'pros' => ['WiFi cepat', 'Sangat nyaman'], 'cons' => ['Harga tinggi']],
            ['place' => 'angkringan-kampus', 'user' => 'budi@example.test', 'ratings' => ['price' => 5, 'atmosphere' => 4], 'comment' => 'Murah meriah, cocok buat nongkrong sampai malam.', 'pros' => ['Sangat murah'], 'cons' => ['Parkir sulit']],
            ['place' => 'nako-cafe', 'user' => 'sinta@example.test', 'ratings' => ['price' => 3, 'comfort' => 4, 'atmosphere' => 4], 'comment' => 'Dessert enak, tapi colokan terbatas.', 'pros' => ['Dessert enak'], 'cons' => ['Stop kontak terbatas']],
        ];

        foreach ($reviews as $data) {
            $placeId = $places[$data['place']];
            $userId = $users[$data['user']]->id;

            $review = Review::updateOrCreate(
                ['user_id' => $userId, 'place_id' => $placeId],
                ['comment' => $data['comment'], 'status' => Review::STATUS_ACTIVE]
            );

            DB::table('review_ratings')->where('review_id', $review->id)->delete();
            foreach ($data['ratings'] as $key => $score) {
                DB::table('review_ratings')->insert([
                    'review_id' => $review->id,
                    'rating_aspect_id' => $aspects[$key],
                    'score' => $score,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            ReviewPoint::where('review_id', $review->id)->delete();
            foreach ($data['pros'] as $pro) {
                ReviewPoint::create(['review_id' => $review->id, 'type' => 'pro', 'content' => $pro]);
            }
            foreach ($data['cons'] as $con) {
                ReviewPoint::create(['review_id' => $review->id, 'type' => 'con', 'content' => $con]);
            }
        }
    }
}
