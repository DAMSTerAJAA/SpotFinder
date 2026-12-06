<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('area')->nullable();          // contoh: "Sekitar Kampus"
            $table->unsignedInteger('price_min')->nullable(); // rupiah, estimasi
            $table->unsignedInteger('price_max')->nullable();
            $table->string('opening_hours')->nullable(); // contoh: "08.00 - 22.00"
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index(['status', 'category_id']);
            $table->index('name');
            $table->index(['price_min', 'price_max']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
