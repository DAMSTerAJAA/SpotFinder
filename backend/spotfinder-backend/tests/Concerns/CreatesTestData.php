<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Facility;
use App\Models\Place;
use App\Models\RatingAspect;
use App\Models\Review;
use App\Models\User;
use App\Services\RatingService;
use App\Services\ReviewService;
use Illuminate\Support\Str;

/**
 * Helper pembuat data uji. Dipakai agar setiap test jelas membaca niatnya
 * tanpa harus mengulang boilerplate relasi.
 */
trait CreatesTestData
{
    protected function makeUser(array $attributes = []): User
    {
        return User::factory()->create($attributes);
    }

    protected function makeAdmin(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['role' => User::ROLE_ADMIN]);
    }

    protected function seedAspects(): void
    {
        $aspects = [
            ['key' => 'price', 'name' => 'Harga', 'sort_order' => 1],
            ['key' => 'wifi', 'name' => 'WiFi', 'sort_order' => 2],
            ['key' => 'facility', 'name' => 'Fasilitas', 'sort_order' => 3],
            ['key' => 'comfort', 'name' => 'Kenyamanan', 'sort_order' => 4],
            ['key' => 'cleanliness', 'name' => 'Kebersihan', 'sort_order' => 5],
            ['key' => 'atmosphere', 'name' => 'Suasana', 'sort_order' => 6],
        ];

        foreach ($aspects as $aspect) {
            RatingAspect::updateOrCreate(['key' => $aspect['key']], $aspect + ['is_active' => true]);
        }
    }

    protected function makeFacility(string $name, string $slug = null): Facility
    {
        return Facility::create(['name' => $name, 'slug' => $slug ?? Str::slug($name)]);
    }

    protected function makePlace(array $attributes = [], array $facilities = []): Place
    {
        $category = $attributes['category_id'] ?? Category::create([
            'name' => 'Cafe ' . Str::random(5),
            'slug' => 'cafe-' . Str::random(5),
        ])->id;

        $place = Place::create($attributes + [
            'category_id' => $category,
            'name' => 'Tempat ' . Str::random(5),
            'slug' => 'tempat-' . Str::random(6),
            'address' => 'Jl. Kampus No. 1',
            'area' => 'Sekitar Kampus',
            'price_min' => 10000,
            'price_max' => 30000,
            'opening_hours' => '08.00 - 22.00',
            'status' => Place::STATUS_ACTIVE,
        ]);

        $pivot = [];
        foreach ($facilities as $name => $status) {
            $facility = Facility::firstWhere('slug', Str::slug($name))
                ?? $this->makeFacility($name);
            $pivot[$facility->id] = ['status' => $status];
        }

        if ($pivot !== []) {
            $place->facilities()->sync($pivot);
        }

        return $place->fresh();
    }

    /**
     * @param  array<string,int>  $ratings
     */
    protected function makeReview(User $user, Place $place, array $ratings = ['wifi' => 5], array $options = []): Review
    {
        $this->seedAspectsIfMissing();

        return app(ReviewService::class)->create($user, $place, [
            'ratings' => $ratings,
            'comment' => $options['comment'] ?? 'Review untuk pengujian otomatis.',
            'pros' => $options['pros'] ?? [],
            'cons' => $options['cons'] ?? [],
        ]);
    }

    protected function seedAspectsIfMissing(): void
    {
        if (RatingAspect::query()->count() === 0) {
            $this->seedAspects();
        }
    }

    protected function ratingService(): RatingService
    {
        return app(RatingService::class);
    }
}
