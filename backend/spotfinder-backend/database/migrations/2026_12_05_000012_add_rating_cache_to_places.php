<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Cache agregat rating pada tabel places.
 * Nilai selalu dihitung ulang oleh App\Services\RatingService setiap kali review berubah,
 * sehingga sumber kebenaran tetap tabel reviews/review_ratings (lihat ADR-004).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->decimal('rating_average', 3, 2)->nullable()->after('status');
            $table->unsignedInteger('reviews_count')->default(0)->after('rating_average');
            $table->timestamp('rating_updated_at')->nullable()->after('reviews_count');
            $table->index(['rating_average', 'reviews_count']);
        });
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropIndex(['rating_average', 'reviews_count']);
            $table->dropColumn(['rating_average', 'reviews_count', 'rating_updated_at']);
        });
    }
};
