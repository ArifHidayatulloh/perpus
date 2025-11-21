@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Laporan Buku Tamu - Bulanan</h1>

    <form method="GET" class="mb-4 flex gap-2 items-end">
        <div>
            <label class="block text-sm text-gray-600">Pilih Bulan</label>
            <input type="month" name="month" value="{{ (request('year') ?? now()->format('Y')) . '-' . (request('month') ?? now()->format('m')) }}" class="border rounded px-2 py-1">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tampilkan</button>
            <a href="{{ route('admin.reports.guest-book.monthly.pdf', request()->all()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
            <a href="{{ route('admin.reports.guest-book.monthly.excel', request()->all()) }}" class="bg-green-600 text-white px-4 py-2 rounded">Download Excel</a>
        </div>
    </form>

    <div class="bg-white shadow rounded p-4">
        <h3 class="font-semibold mb-2">Top Pengunjung Bulan Ini</h3>
        <ol>
            @foreach($topStudents as $s)
                <li>{{ $s['nama'] }} ({{ $s['nis'] }}) — {{ $s['count'] }} kunjungan</li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
