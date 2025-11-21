@extends('layouts.admin')

@section('page-title','Daftar Buku')

@section('admin-content')
<div class="mb-6 flex justify-between items-center">
    <div class="flex gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" placeholder="Cari judul..." value="{{ request('q') }}" class="border p-2" />
            <button class="bg-blue-600 text-white px-3 py-2">Cari</button>
        </form>
    </div>
    <div>
        <a href="{{ route('admin.books.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Tambah Buku</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr class="bg-gray-50">
                <th class="p-3 text-left">Kode</th>
                <th class="p-3 text-left">Judul</th>
                <th class="p-3 text-left">Jenis / Kelas</th>
                <th class="p-3 text-left">Stok</th>
                <th class="p-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td class="p-3">{{ $book->kode_buku }}</td>
                <td class="p-3">{{ $book->judul }}</td>
                <td class="p-3">{{ $book->jenis }} @if($book->kelas) / {{ implode(', ', (array)$book->kelas) }} @endif</td>
                @php $dipinjam = ($book->stok_total ?? 0) - ($book->stok_tersedia ?? 0); @endphp
                <td class="p-3">{{ $book->stok_tersedia }} / {{ $book->stok_total }} <br><small class="text-gray-500">Dipinjam: {{ $dipinjam }}</small></td>
                <td class="p-3">
                    <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-600 mr-2">Edit</a>
                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline-block" onsubmit="return confirm('Hapus buku ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $books->links() }}
</div>
@endsection
