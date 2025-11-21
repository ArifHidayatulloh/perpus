@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Peminjaman (Dipinjam)</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa atau NIS" class="border p-2 rounded w-1/3">
        <button class="ml-2 bg-blue-600 text-white px-3 py-2 rounded">Cari</button>
    </form>

    <div class="bg-white shadow rounded">
        <table class="min-w-full divide-y">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-2 text-left">Kode</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Buku</th>
                    <th class="px-4 py-2 text-left">Tgl Pinjam</th>
                    <th class="px-4 py-2 text-left">Tgl Kembali</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $loan->kode_peminjaman }}</td>
                    <td class="px-4 py-2">{{ $loan->nama_lengkap }}<br><small class="text-gray-500">{{ $loan->nis }}</small></td>
                    <td class="px-4 py-2">{{ optional($loan->book)->judul }}</td>
                    <td class="px-4 py-2">{{ $loan->tanggal_pinjam }}</td>
                        <td class="px-4 py-2">
                            {{ $loan->tanggal_kembali }}
                            @if($loan->status === 'Dipinjam' && \Carbon\Carbon::parse($loan->tanggal_kembali)->isPast())
                                <div class="inline-block ml-2 px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Terlambat Mengembalikan</div>
                            @endif
                        </td>
                    <td class="px-4 py-2">
                        <a href="{{ route('admin.loans.show', $loan->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">Lihat</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $loans->withQueryString()->links() }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Peminjaman (Sedang Dipinjam)</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2">Kode</th>
                <th class="p-2">Nama</th>
                <th class="p-2">NIS</th>
                <th class="p-2">Buku</th>
                <th class="p-2">Tanggal Pinjam</th>
                <th class="p-2">Tanggal Kembali</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($loans as $loan)
            <tr class="border-t">
                <td class="p-2">{{ $loan->kode_pinjam }}</td>
                <td class="p-2">{{ $loan->nama_lengkap }}</td>
                <td class="p-2">{{ $loan->nis }}</td>
                <td class="p-2">{{ $loan->book->judul ?? '-' }}</td>
                <td class="p-2">{{ $loan->tanggal_pinjam }}</td>
                <td class="p-2">{{ $loan->tanggal_kembali }}</td>
                <td class="p-2">
                    <a href="{{ route('admin.loans.show', $loan) }}" class="text-blue-600">Lihat</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">{{ $loans->links() }}</div>
</div>
@endsection
