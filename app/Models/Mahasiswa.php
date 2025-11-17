<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'mahasiswas'; // Nama tabel di database

    /**
     * Kolom yang bisa diisi secara mass-assignment.
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'nim',
        'prodi',
    ];

    /**
     * Konversi otomatis kolom ke tipe data PHP.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
