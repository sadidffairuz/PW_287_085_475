<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Task 02: Build Program Model (Eloquent ORM)
 * Menghubungkan aplikasi Laravel dengan tabel `programs`.
 */
class Program extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'image',
    ];
}
