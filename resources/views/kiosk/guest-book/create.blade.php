@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Isi Data Diri</h1>

    <div class="mb-4">
        <strong>Aktivitas:</strong> {{ $aktivitas }}
        @if($book)
            <div class="mt-2">Buku: {{ $book->judul }} ({{ $book->kode_buku }})</div>
        @endif
    </div>

    <form method="POST" action="{{ route('kiosk.guest-book.store') }}" class="max-w-xl">
        @csrf
        <input type="hidden" name="aktivitas" value="{{ $aktivitas }}" />
        <input type="hidden" name="book_id" value="{{ $book? $book->id : '' }}" />

        <div class="mb-2">
            <label>Nama Lengkap</label>
            <input name="nama_lengkap" class="w-full border p-2" required />
        </div>
        <div class="mb-2">
            <label>NIS</label>
            <input name="nis" class="w-full border p-2" required />
        </div>
        <div class="mb-2">
            <label>Kelas</label>
            <input name="kelas" class="w-full border p-2" required />
        </div>
        <div class="mb-2">
            <label>No HP</label>
            <input name="no_hp" class="w-full border p-2" />
        </div>
        <div class="mb-4">
            <label>Email</label>
            <input name="email" type="email" class="w-full border p-2" />
        </div>

        <div>
            <button class="bg-green-600 text-white px-4 py-2">Kirim</button>
        </div>
    </form>
</div>
@endsection
