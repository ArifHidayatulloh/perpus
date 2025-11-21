@props(['book' => null, 'kelasOptions' => [], 'jenisOptions' => []])

<div class="space-y-4">
    <div>
        <label class="block text-sm">Kode Buku</label>
        <input name="kode_buku" value="{{ old('kode_buku', $book->kode_buku ?? '') }}" class="w-full border p-2" required />
    </div>

    <div>
        <label class="block text-sm">Judul</label>
        <input name="judul" value="{{ old('judul', $book->judul ?? '') }}" class="w-full border p-2" required />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Penerbit</label>
            <input name="penerbit" value="{{ old('penerbit', $book->penerbit ?? '') }}" class="w-full border p-2" />
        </div>
        <div>
            <label class="block text-sm">Tahun Terbit</label>
            <input name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit ?? '') }}" class="w-full border p-2" />
        </div>
    </div>

    <div>
        <label class="block text-sm">Jenis</label>
        <select name="jenis" class="w-full border p-2">
            <option value="">-- Pilih Jenis --</option>
            @foreach($jenisOptions as $j)
                <option value="{{ $j }}" {{ (old('jenis') ?? ($book->jenis ?? '')) == $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm">Kelas (untuk LKS / Buku Paket)</label>
        <select name="kelas[]" multiple class="w-full border p-2">
            @foreach($kelasOptions as $k)
                <option value="{{ $k }}" {{ in_array($k, old('kelas', (array)($book->kelas ?? []))) ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Stok Total</label>
            <input name="stok_total" type="number" min="0" value="{{ old('stok_total', $book->stok_total ?? 0) }}" class="w-full border p-2" required />
        </div>
        <div>
            <label class="block text-sm">Stok Tersedia</label>
            <input name="stok_tersedia" type="number" min="0" value="{{ old('stok_tersedia', $book->stok_tersedia ?? 0) }}" class="w-full border p-2" required />
        </div>
    </div>
</div>
