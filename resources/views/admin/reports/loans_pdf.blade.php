<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>body{font-family: DejaVu Sans, sans-serif; font-size:12px;} table{width:100%; border-collapse:collapse;} th,td{border:1px solid #ddd; padding:6px;}</style>
</head>
<body>
    <h2>Laporan Peminjaman</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->kode_peminjaman }}</td>
                <td>{{ $loan->nama_lengkap }}</td>
                <td>{{ $loan->nis }}</td>
                <td>{{ optional($loan->book)->judul }}</td>
                <td>{{ $loan->tanggal_pinjam }}</td>
                <td>{{ $loan->tanggal_kembali }}</td>
                <td>{{ $loan->status }}</td>
                <td>{{ $loan->denda }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
