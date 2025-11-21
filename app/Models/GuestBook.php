<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestBook extends Model
{
    use HasFactory;

    protected $table = 'guest_books';

    protected $fillable = [
        'nama_lengkap','nis','kelas','no_hp','email','aktivitas','book_id','tanggal','waktu'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
