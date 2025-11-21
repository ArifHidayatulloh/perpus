@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Laporan</h1>

    <div class="bg-white shadow rounded p-4">
        <h2 class="font-semibold mb-2">Laporan Peminjaman</h2>
        <form method="GET" class="mb-4 flex gap-2 items-end">
            <div>
                <label class="block text-sm text-gray-600">Start</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="border rounded px-2 py-1">
            </div>
            <div>
                <label class="block text-sm text-gray-600">End</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="border rounded px-2 py-1">
            </div>
            <div>
                <label class="block text-sm text-gray-600">Status</label>
                <select name="status" class="border rounded px-2 py-1">
                    <option value="">-- All --</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
                <a href="{{ route('admin.reports.loans.pdf', request()->all()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
                <a href="{{ route('admin.reports.loans.excel', request()->all()) }}" class="bg-green-600 text-white px-4 py-2 rounded">Download Excel</a>
            </div>
        </form>

        @if(isset($loans))
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-2">Kode</th>
                        <th class="text-left p-2">Nama</th>
                        <th class="text-left p-2">Buku</th>
                        <th class="text-left p-2">Pinjam</th>
                        <th class="text-left p-2">Kembali</th>
                        <th class="text-left p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td class="p-2 border-t">{{ $loan->kode_peminjaman }}</td>
                            <td class="p-2 border-t">{{ $loan->nama_lengkap }}</td>
                            <td class="p-2 border-t">{{ optional($loan->book)->judul }}</td>
                            <td class="p-2 border-t">{{ $loan->tanggal_pinjam }}</td>
                            <td class="p-2 border-t">{{ $loan->tanggal_kembali }}</td>
                            <td class="p-2 border-t">{{ $loan->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-4 text-gray-500">No loans found for the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
