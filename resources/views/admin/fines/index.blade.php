@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Denda</h1>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS" class="border p-2 rounded w-1/3">
        <select name="status" class="border p-2 rounded">
            <option value="">Semua</option>
            <option value="Belum" {{ request('status')=='Belum'?'selected':'' }}>Belum</option>
            <option value="Lunas" {{ request('status')=='Lunas'?'selected':'' }}>Lunas</option>
        </select>
        <button class="ml-2 bg-blue-600 text-white px-3 py-2 rounded">Filter</button>
    </form>

    <div class="bg-white shadow rounded">
        <table class="min-w-full divide-y">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-2 text-left">Kwitansi</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Jumlah</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fines as $fine)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $fine->kode_kwitansi }}</td>
                    <td class="px-4 py-2">{{ $fine->nama_siswa }}<br><small class="text-gray-500">{{ $fine->nis }}</small></td>
                    <td class="px-4 py-2">Rp {{ number_format($fine->jumlah_denda,2,',','.') }}</td>
                    <td class="px-4 py-2">{{ $fine->status_bayar }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('admin.fines.show', $fine->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">Lihat</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $fines->withQueryString()->links() }}</div>
</div>
@endsection
