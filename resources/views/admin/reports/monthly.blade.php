@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Laporan Bulanan</h1>

    <form method="GET" class="mb-4 flex gap-2 items-end">
        <div>
            <label class="block text-sm text-gray-600">Bulan</label>
            <input type="month" name="month" value="{{ (request('year') ?? now()->format('Y')) . '-' . (request('month') ?? now()->format('m')) }}" class="border rounded px-2 py-1">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Show</button>
            <a href="{{ route('admin.reports.monthly.pdf', request()->all()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
            <a href="{{ route('admin.reports.monthly.excel', request()->all()) }}" class="bg-green-600 text-white px-4 py-2 rounded">Download Excel</a>
        </div>
    </form>

    <div class="bg-white shadow rounded p-4">
        <div class="mb-4">
            <strong>Total Peminjaman:</strong> {{ $totalLoans ?? 0 }}
        </div>
        <div class="mb-4">
            <strong>Total Denda:</strong> Rp {{ number_format($totalFines ?? 0, 0, ',', '.') }}
        </div>

        <h3 class="font-semibold mb-2">Top Buku</h3>
        <ul>
            @foreach(($topBooksDetailed ?? []) as $title => $count)
                <li>{{ $title }} — {{ $count }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
