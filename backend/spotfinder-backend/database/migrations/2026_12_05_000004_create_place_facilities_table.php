<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('place_id')->constrained()->cascadeOnDelete();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            // "unknown" wajib dibedakan dari "unavailable" (BR-12 / NFR-DATA-02).
            $table->enum('status', ['available', 'unavailable', 'unknown'])->default('unknown');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['place_id', 'facility_id']);
            $table->index(['facility_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_facilities');
    }
};
