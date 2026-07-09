<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    // Daftarkan semua nama kolom di sini agar diizinkan masuk ke database
    protected $fillable = [
    'pelatihan',
    'nomor_identitas',
    'nama',
    'tempat_lahir',
    'tanggal_lahir',
    'agama',
    'alamat',
    'no_telepon',
    'email'
];
}