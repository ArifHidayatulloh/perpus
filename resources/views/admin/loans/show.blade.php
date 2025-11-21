@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Detail Peminjaman</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white p-4 rounded shadow mb-4">
        <p><strong>Kode:</strong> {{ $loan->kode_peminjaman }}</p>
        <p><strong>Nama:</strong> {{ $loan->nama_lengkap }} ({{ $loan->nis }})</p>
        <p><strong>Buku:</strong> {{ $loan->book->judul ?? '-' }}</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $loan->tanggal_pinjam }}</p>
        <p><strong>Tanggal Kembali:</strong> {{ $loan->tanggal_kembali }}</p>
        <p><strong>Status:</strong> {{ $loan->status }}</p>
    </div>

    @if($loan->status == 'Dipinjam')
        <form action="{{ route('admin.loans.processReturn', $loan) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Proses Pengembalian</button>
            <a href="{{ route('admin.loans.index') }}" class="ml-2 text-sm text-gray-600">Kembali</a>
        </form>
    @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
            <p class="font-semibold">Sudah dikembalikan pada: {{ $loan->tanggal_dikembalikan }}</p>
            <p>Hari terlambat: {{ $loan->hari_terlambat }} hari</p>
            <p>Denda: Rp {{ number_format($loan->denda,2,',','.') }}</p>
        </div>

        <div class="mt-4">
            @if($loan->status == 'Dikembalikan')
                <a href="{{ route('admin.loans.receipt', $loan) }}" class="bg-gray-800 text-white px-3 py-2 rounded">Cetak Kwitansi</a>
            @endif
            <a href="{{ route('admin.loans.index') }}" class="ml-2 text-sm text-gray-600">Kembali ke daftar</a>
        </div>
    @endif
</div>
@endsection
