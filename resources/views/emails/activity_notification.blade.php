<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $data['subject'] ?? 'Notifikasi Perpustakaan' }}</title>
</head>
<body>
  <h2>{{ $data['title'] ?? 'Notifikasi Aktivitas Perpustakaan' }}</h2>

  <p>Halo {{ $data['nama_lengkap'] ?? '-' }},</p>

  <p>Berikut ringkasan aktivitas Anda:</p>

  <ul>
    <li><strong>Aktivitas:</strong> {{ $data['aktivitas'] ?? '-' }}</li>
    @if(!empty($data['kode_peminjaman']))
      <li><strong>Kode Peminjaman:</strong> {{ $data['kode_peminjaman'] }}</li>
    @endif
    @if(!empty($data['judul_buku']))
      <li><strong>Buku:</strong> {{ $data['judul_buku'] }} ({{ $data['kode_buku'] ?? '' }})</li>
    @endif
    @if(!empty($data['tanggal_pinjam']))
      <li><strong>Tanggal Pinjam:</strong> {{ $data['tanggal_pinjam'] }}</li>
      <li><strong>Tanggal Kembali:</strong> {{ $data['tanggal_kembali'] }}</li>
    @endif
  </ul>

  <p>Terima kasih telah menggunakan layanan perpustakaan.</p>

  <p>-- {{ config('library.school_name') }}</p>
</body>
</html>
