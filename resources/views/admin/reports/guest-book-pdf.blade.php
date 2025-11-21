<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Buku Tamu</title>
    <style>body{font-family: DejaVu Sans, sans-serif; font-size:12px;} table{width:100%; border-collapse:collapse;} th,td{border:1px solid #ddd; padding:6px;}</style>
</head>
<body>
    <h2>Laporan Buku Tamu</h2>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Keperluan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guestBooks as $g)
            <tr>
                <td>{{ $g->nama_lengkap }}</td>
                <td>{{ $g->nis }}</td>
                <td>{{ $g->aktivitas }}</td>
                <td>{{ $g->created_at ?? ($g->tanggal . ' ' . $g->waktu) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
