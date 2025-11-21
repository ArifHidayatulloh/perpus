<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name','EjaBaca') }} — Kiosk</title>
    {{-- Vite will inject CSS and JS in dev/build. --}}
    @vite(['resources/css/app.css','resources/js/app.js'])
  </head>
  <body class="bg-gray-50 min-h-screen text-gray-800">
    <header class="bg-white shadow">
      <div class="max-w-4xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-red-500 rounded flex items-center justify-center text-white font-bold">EB</div>
          <div>
            <h1 class="text-xl font-semibold">{{ config('app.name','EjaBaca') }}</h1>
            <p class="text-sm text-gray-500">Self-service library kiosk</p>
          </div>
        </div>
        <nav class="flex items-center gap-4 text-sm">
          <a href="{{ route('kiosk.books.index') }}" class="text-blue-600 hover:underline">Daftar Buku</a>
          <a href="{{ route('kiosk.loans.create') }}" class="text-blue-600 hover:underline">Pinjam Buku</a>
          <a href="{{ route('kiosk.guest-book.create') }}" class="text-blue-600 hover:underline">Buku Tamu</a>
          <a href="{{ route('admin.login') }}" class="text-gray-600 hover:underline">Admin</a>
        </nav>
      </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-2">Selamat datang di Kiosk EjaBaca</h2>
        <p class="text-gray-600">Gunakan menu cepat untuk mencari buku, mencatat data siswa, atau melakukan peminjaman tanpa login.</p>
      </section>

      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('kiosk.books.index') }}" class="block p-6 bg-white rounded shadow hover:shadow-md">
          <h3 class="font-semibold">Cari Buku</h3>
          <p class="text-sm text-gray-500">Telusuri koleksi berdasarkan jenis, kelas, atau kata kunci.</p>
        </a>

        <a href="{{ route('kiosk.loans.create') }}" class="block p-6 bg-white rounded shadow hover:shadow-md">
          <h3 class="font-semibold">Pinjam Buku</h3>
          <p class="text-sm text-gray-500">Isi data siswa lalu pilih buku untuk dipinjam.</p>
        </a>

        <a href="{{ route('kiosk.guest-book.create') }}" class="block p-6 bg-white rounded shadow hover:shadow-md">
          <h3 class="font-semibold">Catat Buku Tamu</h3>
          <p class="text-sm text-gray-500">Sambil menggunakan kiosk, catat kehadiran dan kontak siswa.</p>
        </a>
      </section>

      <section>
        <h3 class="text-lg font-semibold mb-4">Buku Terbaru</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          @php $featured = \App\Models\Book::orderBy('created_at','desc')->take(6)->get(); @endphp
          @forelse($featured as $b)
            <div class="p-4 bg-white rounded shadow">
              <div class="font-semibold">{{ $b->judul }}</div>
              <div class="text-sm text-gray-500">{{ $b->pengarang ?? ($b->penerbit ?? '-') }}</div>
              <div class="mt-2 text-xs text-gray-600">Jenis: {{ $b->jenis ?? '-' }} • Stok: {{ $b->stok_tersedia ?? 0 }}</div>
            </div>
          @empty
            <div class="col-span-3 p-4 bg-white rounded shadow text-gray-500">Tidak ada buku tersedia.</div>
          @endforelse
        </div>
      </section>
    </main>

    <footer class="mt-12 py-6 bg-white border-t">
      <div class="max-w-4xl mx-auto px-6 text-sm text-gray-500 flex items-center justify-between">
        <div>© {{ date('Y') }} {{ config('app.name','EjaBaca') }}</div>
        <div>Versi dev</div>
      </div>
    </footer>
  </body>
</html>
