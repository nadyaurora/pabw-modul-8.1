<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            // Membuat kolom pada tabel 'mahasiswas'
            $table->id();                    // Kolom id (auto increment)
            $table->string('nama');          // Kolom nama (varchar 255)
            $table->string('nim')->unique(); // Kolom NIM, harus unik
            $table->string('prodi');         // Kolom prodi (program studi)
            $table->timestamps();            // Kolom created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas'); // Hapus tabel jika sudah ada
    }
};
