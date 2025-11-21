<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LoansExport implements FromCollection, WithHeadings
{
    protected $loans;

    public function __construct($loans = null)
    {
        $this->loans = $loans;
    }

    public function collection()
    {
        $collection = $this->loans ?? Loan::with('book')->get();

        return $collection->map(function($loan) {
            return [
                'kode_peminjaman' => $loan->kode_peminjaman,
                'nama_lengkap' => $loan->nama_lengkap,
                'nis' => $loan->nis,
                'book' => optional($loan->book)->judul,
                'tanggal_pinjam' => $loan->tanggal_pinjam,
                'tanggal_kembali' => $loan->tanggal_kembali,
                'status' => $loan->status,
                'denda' => $loan->denda,
            ];
        });
    }

    public function headings(): array
    {
        return ['Kode', 'Nama', 'NIS', 'Buku', 'Tanggal Pinjam', 'Tanggal Kembali', 'Status', 'Denda'];
    }
}
