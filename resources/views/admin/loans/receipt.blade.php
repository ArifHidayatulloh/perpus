<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pengembalian - {{ $loan->kode_peminjaman }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111; }
        .header { text-align: center; margin-bottom: 20px; }
        .box { border: 1px solid #ddd; padding: 12px; margin-bottom: 12px; }
        .two-col { display:flex; justify-content:space-between; }
        .small { font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Kwitansi Pengembalian Buku</h2>
        <p class="small">{{ config('library.school_name') }}</p>
    </div>

    <div class="box">
        <div class="two-col">
            <div>
                <p><strong>Kode Peminjaman:</strong> {{ $loan->kode_peminjaman }}</p>
                <p><strong>Nama:</strong> {{ $loan->nama_lengkap }} ({{ $loan->nis }})</p>
                <p><strong>Buku:</strong> {{ optional($loan->book)->judul }}</p>
            </div>
            <div>
                <p><strong>Tgl Pinjam:</strong> {{ $loan->tanggal_pinjam }}</p>
                <p><strong>Tgl Kembali (Jadwal):</strong> {{ $loan->tanggal_kembali }}</p>
                <p><strong>Tgl Dikembalikan:</strong> {{ $loan->tanggal_dikembalikan }}</p>
            </div>
        </div>
    </div>

    <div class="box">
        <p><strong>Rincian Denda</strong></p>
        <p>Hari Terlambat: {{ $loan->hari_terlambat }} hari</p>
        <p>Jumlah Denda: Rp {{ number_format($loan->denda ?? 0,2,',','.') }}</p>
    </div>

    <div class="box">
        <p class="small">Terima kasih. Kwitansi ini berlaku sebagai bukti pengembalian.</p>
    </div>
</body>
</html>
