<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kwitansi','loan_id','nama_siswa','nis','jumlah_denda','status_bayar','tanggal_bayar','admin_id'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
