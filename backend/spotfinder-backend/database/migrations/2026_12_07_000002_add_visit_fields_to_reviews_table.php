<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dua komponen form tambahan pada review (kebutuhan kriteria tugas):
 *  - visit_time  → Spinner (Selection) "waktu kunjungan"
 *  - would_return → CheckBox "akan datang lagi"
 * Keduanya opsional agar review lama tetap valid.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('visit_time', 20)->nullable()->after('photo_size');
            $table->boolean('would_return')->nullable()->after('visit_time');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['visit_time', 'would_return']);
        });
    }
};
