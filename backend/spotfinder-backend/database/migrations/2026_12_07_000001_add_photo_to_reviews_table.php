<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Foto pada review (fitur tambahan).
 *
 * Berkas fisik disimpan di storage/app/public/reviews (disk "public"),
 * sedangkan metadata-nya (path relatif + ukuran byte) disimpan di tabel reviews
 * agar bisa ditampilkan, diaudit, dan dihapus bersama review-nya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('comment');
            $table->unsignedInteger('photo_size')->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'photo_size']);
        });
    }
};
