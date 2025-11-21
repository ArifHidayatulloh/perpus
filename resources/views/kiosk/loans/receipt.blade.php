@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Bukti Peminjaman</h1>

    <div class="bg-white border p-6 rounded">
        <p><strong>Kode Peminjaman:</strong> {{ $loan->kode_peminjaman }}</p>
        <p><strong>Nama:</strong> {{ $loan->nama_lengkap }}</p>
        <p><strong>NIS:</strong> {{ $loan->nis }}</p>
        <p><strong>Kelas:</strong> {{ $loan->kelas }}</p>
        <hr class="my-4" />
        <p><strong>Buku:</strong> {{ $loan->book->judul ?? '-' }} ({{ $loan->book->kode_buku ?? '' }})</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $loan->tanggal_pinjam }}</p>
        <p><strong>Tanggal Kembali:</strong> {{ $loan->tanggal_kembali }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ url('/') }}" class="text-blue-600">Kembali ke Beranda</a>
    </div>
</div>
@endsection
