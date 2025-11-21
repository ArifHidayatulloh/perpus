@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Laporan Buku Tamu</h1>

    <form method="GET" class="mb-4">
        <div class="flex gap-2">
            <input type="date" name="start_date" class="border p-2" value="{{ request('start_date') }}">
            <input type="date" name="end_date" class="border p-2" value="{{ request('end_date') }}">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
        </div>
    </form>

    <div class="bg-white shadow rounded p-4">
        <div class="flex gap-2 mb-4">
            <a href="{{ route('admin.reports.guest-book.pdf', request()->all()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
            <a href="{{ route('admin.reports.guest-book.excel', request()->all()) }}" class="bg-green-600 text-white px-4 py-2 rounded">Download Excel</a>
            <a href="{{ route('admin.reports.guest-book.csv', request()->all()) }}" class="bg-yellow-600 text-white px-4 py-2 rounded">Download CSV</a>
        </div>

        <table class="w-full">
            <thead>
                <tr><th class="border px-2 py-1">Nama</th><th class="border px-2 py-1">NIS</th><th class="border px-2 py-1">Keperluan</th><th class="border px-2 py-1">Waktu</th></tr>
            </thead>
            <tbody>
                    @foreach($guestBooks as $g)
                <tr>
                        <td class="border px-2 py-1">{{ $g->nama_lengkap }}</td>
                        <td class="border px-2 py-1">{{ $g->nis }}</td>
                        <td class="border px-2 py-1">{{ $g->aktivitas }}</td>
                        <td class="border px-2 py-1">{{ $g->created_at ?? ($g->tanggal . ' ' . $g->waktu) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
