<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            // Menggantikan tabel review_pros/review_cons pada draft Phase 2.
            $table->enum('type', ['pro', 'con']);
            $table->string('content');
            $table->timestamps();

            $table->index(['review_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_points');
    }
};
