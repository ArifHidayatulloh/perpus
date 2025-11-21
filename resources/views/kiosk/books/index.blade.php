@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Daftar Buku</h1>

    <form method="GET" class="mb-4 flex flex-wrap gap-2 items-center">
        <input type="text" name="q" placeholder="Cari judul..." value="{{ request('q') }}" class="border p-2" />

        <select name="jenis" class="border p-2">
            <option value="">Semua Jenis</option>
            @foreach($jenisList as $j)
                <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>

        <select name="kelas" class="border p-2">
            <option value="">Semua Kelas</option>
            @foreach($kelasOptions as $k)
                <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>

        <button class="bg-blue-600 text-white px-4 py-2">Filter</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($books as $book)
            <div class="border p-4 rounded">
                <h3 class="font-semibold">{{ $book->kode_buku }} - {{ $book->judul }}</h3>
                <p class="text-sm">Penerbit: {{ $book->penerbit ?? '-' }} | Tahun: {{ $book->tahun_terbit ?? '-' }}</p>
                @php $dipinjam = ($book->stok_total ?? 0) - ($book->stok_tersedia ?? 0); @endphp
                <p class="text-sm">Jenis: {{ $book->jenis ?? ($book->kategori ?? '-') }} @if($book->kelas) | Kelas: {{ implode(', ', (array)$book->kelas) }} @endif | Stok: {{ $book->stok_tersedia }} (Dipinjam: {{ $dipinjam }})</p>
                <div class="mt-2">
                    <a href="{{ route('kiosk.guest-book.create', ['aktivitas' => 'Baca Buku', 'book_id' => $book->id]) }}" class="text-blue-600 mr-2">Baca</a>
                    @if($book->stok_tersedia > 0)
                        <a href="{{ route('kiosk.loans.create', ['book_id' => $book->id]) }}" class="text-green-600">Pinjam</a>
                    @else
                        <span class="text-red-600">Tidak Tersedia</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
</div>
@endsection
