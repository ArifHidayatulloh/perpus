@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Konfirmasi Peminjaman</h1>

    <form method="POST" action="{{ route('kiosk.loans.store') }}" class="max-w-xl">
        @csrf
        <input type="hidden" name="book_id" value="{{ request('book_id', $data['book_id'] ?? '') }}" />

        <div class="mb-2">
            <label>Nama Lengkap</label>
            <input name="nama_lengkap" class="w-full border p-2" required value="{{ $data['nama_lengkap'] ?? '' }}" />
        </div>
        <div class="mb-2">
            <label>NIS</label>
            <input name="nis" class="w-full border p-2" required value="{{ $data['nis'] ?? '' }}" />
        </div>
        <div class="mb-2">
            <label>Kelas</label>
            <input name="kelas" class="w-full border p-2" required value="{{ $data['kelas'] ?? '' }}" />
        </div>
        <div class="mb-2">
            <label>No HP</label>
            <input name="no_hp" class="w-full border p-2" value="{{ $data['no_hp'] ?? '' }}" />
        </div>
        <div class="mb-4">
            <label>Email</label>
            <input name="email" type="email" class="w-full border p-2" value="{{ $data['email'] ?? '' }}" />
        </div>

        <div>
            <button class="bg-green-600 text-white px-4 py-2">Konfirmasi Pinjam</button>
        </div>
    </form>
</div>
@endsection
