<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            // Tambahkan relasi foreign key ke tabel users
            if (!Schema::hasColumn('uploads', 'users')) {
                $table->foreignId('user_id')
                      ->constrained('users')
                      ->onDelete('cascade');
            }
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            // Cek apakah kolom ada sebelum menghapus
            if (Schema::hasColumn('uploads', 'users')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};