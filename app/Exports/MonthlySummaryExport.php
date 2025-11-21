<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class MonthlySummaryExport implements FromCollection, WithHeadings
{
    protected $loans;

    public function __construct($loans)
    {
        $this->loans = $loans;
    }

    public function collection()
    {
        // produce rows: kode, nama, buku, tanggal_pinjam, tanggal_kembali, status, denda
        return $this->loans->map(function($loan) {
            return [
                $loan->kode_peminjaman,
                $loan->nama_lengkap,
                optional($loan->book)->judul,
                $loan->tanggal_pinjam,
                $loan->tanggal_kembali,
                $loan->status,
                $loan->denda,
            ];
        });
    }

    public function headings(): array
    {
        return ['Kode', 'Nama', 'Buku', 'Tanggal Pinjam', 'Tanggal Kembali', 'Status', 'Denda'];
    }
}
