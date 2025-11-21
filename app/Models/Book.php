<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_buku', 'judul', 'penerbit', 'tahun_terbit', 'jenis', 'kelas', 'stok_total', 'stok_tersedia'
    ];

    protected $casts = [
        'kelas' => 'array',
    ];
}
