<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rating_aspect_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('score'); // 1..5, dijaga CHECK constraint di bawah
            $table->timestamps();

            $table->unique(['review_id', 'rating_aspect_id']);
            $table->index(['rating_aspect_id', 'score']);
        });

        // Constraint skor 1..5 di level database (bukan hanya validasi aplikasi).
        DB::statement('ALTER TABLE review_ratings ADD CONSTRAINT chk_review_ratings_score CHECK (score BETWEEN 1 AND 5)');
    }

    public function down(): void
    {
        Schema::dropIfExists('review_ratings');
    }
};
