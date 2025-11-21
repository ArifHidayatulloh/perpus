<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_peminjaman','nama_lengkap','nis','kelas','no_hp','email','book_id','tanggal_pinjam','tanggal_kembali','tanggal_dikembalikan','status','hari_terlambat','denda','admin_id'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function fine()
    {
        return $this->hasOne(\App\Models\Fine::class);
    }
}
