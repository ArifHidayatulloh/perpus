<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LoanService
{
    /**
     * Create a loan transactionally, update book stock, and return Loan instance.
     * $data must include: nama_lengkap, nis, kelas, book_id, no_hp (opt), email (opt)
     */
    public function createLoan(array $data): Loan
    {
        return DB::transaction(function () use ($data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if ($book->stok_tersedia <= 0) {
                throw new \Exception('Stok tidak tersedia');
            }

            // Generate kode peminjaman PM-YYYYMMDD-XXX
            $date = now()->format('Ymd');
            $prefix = "PM-{$date}-";
            $last = Loan::where('kode_peminjaman', 'like', "{$prefix}%")->orderBy('id', 'desc')->first();
            $seq = 1;
            if ($last) {
                $parts = explode('-', $last->kode_peminjaman);
                $seq = intval(end($parts)) + 1;
            }
            $kode = $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);

            $maxDays = intval(config('library.max_loan_days', 7));
            $tanggalPinjam = now()->toDateString();
            $tanggalKembali = now()->addDays($maxDays)->toDateString();

            $loan = Loan::create(array_merge($data, [
                'kode_peminjaman' => $kode,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'status' => 'Dipinjam',
            ]));

            $book->stok_tersedia = max(0, $book->stok_tersedia - 1);
            $book->save();

            return $loan;
        });
    }
}
