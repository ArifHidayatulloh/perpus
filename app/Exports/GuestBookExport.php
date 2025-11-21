<?php

namespace App\Exports;

use Illuminate\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GuestBookExport implements FromCollection, WithHeadings
{
    protected $guestBooks;

    public function __construct($guestBooks)
    {
        $this->guestBooks = $guestBooks;
    }

    public function collection()
    {
        return $this->guestBooks->map(function($g) {
            return [
                'nama_lengkap' => $g->nama_lengkap,
                'nis' => $g->nis,
                'aktivitas' => $g->aktivitas,
                'waktu' => $g->created_at ? $g->created_at->toDateTimeString() : ($g->tanggal . ' ' . $g->waktu),
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama', 'NIS', 'Aktivitas', 'Waktu'];
    }
}
