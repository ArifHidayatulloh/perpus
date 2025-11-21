<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\GuestBook;
use Illuminate\Http\Request;
use App\Services\EmailService;

class GuestBookController extends Controller
{
    public function create(Request $request)
    {
        $aktivitas = $request->get('aktivitas', 'Baca Buku');
        $book = null;
        if ($request->filled('book_id')) {
            $book = Book::find($request->book_id);
        }

        return view('kiosk.guest-book.create', compact('aktivitas','book'));
    }

    public function store(Request $request, EmailService $emailService)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required','string','min:3'],
            'nis' => ['required','digits_between:5,10'],
            'kelas' => ['required','string'],
            'no_hp' => ['nullable','regex:/^08[0-9]{8,11}$/'],
            'email' => ['nullable','email'],
            'aktivitas' => ['required','in:Baca Buku,Pinjam Buku,Moving Class'],
            'book_id' => ['nullable','exists:books,id'],
        ]);

        $guest = GuestBook::create(array_merge($data, [
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
        ]));

        // Send activity email if email provided
        if (!empty($data['email'])) {
            $emailService->sendActivityEmail($data['email'], [
                'subject' => 'Konfirmasi Aktivitas Perpustakaan',
                'title' => 'Konfirmasi Aktivitas Perpustakaan',
                'nama_lengkap' => $data['nama_lengkap'],
                'aktivitas' => $data['aktivitas'],
                'judul_buku' => $guest->book? $guest->book->judul : null,
                'kode_buku' => $guest->book? $guest->book->kode_buku : null,
            ]);
        }

        return view('kiosk.guest-book.success', compact('guest'));
    }
}
