<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LoanService;
use App\Services\EmailService;
use App\Models\GuestBook;

class LoanController extends Controller
{
    protected $loanService;
    protected $emailService;

    public function __construct(LoanService $loanService, EmailService $emailService)
    {
        $this->loanService = $loanService;
        $this->emailService = $emailService;
    }

    public function create(Request $request)
    {
        // show confirmation page before store
        $bookId = $request->book_id;
        $data = $request->only(['nama_lengkap','nis','kelas','no_hp','email','book_id']);
        return view('kiosk.loans.create', compact('data'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required','string','min:3'],
            'nis' => ['required','digits_between:5,10'],
            'kelas' => ['required','string'],
            'no_hp' => ['nullable','regex:/^08[0-9]{8,11}$/'],
            'email' => ['nullable','email'],
            'book_id' => ['required','exists:books,id'],
        ]);

        // create loan
        $loan = $this->loanService->createLoan($data);

        // record guest book entry
        GuestBook::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'nis' => $data['nis'],
            'kelas' => $data['kelas'],
            'no_hp' => $data['no_hp'] ?? null,
            'email' => $data['email'] ?? null,
            'aktivitas' => 'Pinjam Buku',
            'book_id' => $data['book_id'],
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
        ]);

        // send email
        if (!empty($data['email'])) {
            $this->emailService->sendActivityEmail($data['email'], [
                'subject' => 'Bukti Peminjaman Buku',
                'title' => 'Bukti Peminjaman Buku',
                'nama_lengkap' => $data['nama_lengkap'],
                'aktivitas' => 'Pinjam Buku',
                'kode_peminjaman' => $loan->kode_peminjaman,
                'judul_buku' => $loan->book? $loan->book->judul : null,
                'kode_buku' => $loan->book? $loan->book->kode_buku : null,
                'tanggal_pinjam' => $loan->tanggal_pinjam,
                'tanggal_kembali' => $loan->tanggal_kembali,
            ]);
        }

        return redirect()->route('kiosk.loans.receipt', ['loan' => $loan->id]);
    }

    public function receipt($loanId)
    {
        $loan = \App\Models\Loan::with('book')->findOrFail($loanId);
        return view('kiosk.loans.receipt', compact('loan'));
    }
}
