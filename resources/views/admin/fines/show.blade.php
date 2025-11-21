@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Detail Denda</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white p-4 rounded shadow mb-4">
        <p><strong>Kode Kwitansi:</strong> {{ $fine->kode_kwitansi }}</p>
        <p><strong>Nama:</strong> {{ $fine->nama_siswa }} ({{ $fine->nis }})</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($fine->jumlah_denda,2,',','.') }}</p>
        <p><strong>Status:</strong> {{ $fine->status_bayar }}</p>
        <p><strong>Tgl Dibuat:</strong> {{ $fine->created_at->toDateString() }}</p>
    </div>

    @if($fine->status_bayar === 'Belum')
    <form method="POST" action="{{ route('admin.fines.pay', $fine->id) }}">
        @csrf
        <button class="bg-green-600 text-white px-4 py-2 rounded">Tandai Lunas</button>
        <a href="{{ route('admin.fines.index') }}" class="ml-2 text-sm text-gray-600">Kembali</a>
    </form>
    @else
    <div class="bg-green-50 border-l-4 border-green-400 p-4">
        <p><strong>Lunas pada:</strong> {{ $fine->tanggal_bayar }}</p>
        <p>Diproses oleh admin: {{ optional($fine->admin)->username ?? '-' }}</p>
    </div>
    <div class="mt-4"><a href="{{ route('admin.fines.index') }}" class="text-sm text-gray-600">Kembali</a></div>
    @endif
</div>
@endsection
