<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Guest Book - Top Students</title>
    <style>body { font-family: DejaVu Sans, sans-serif; }</style>
</head>
<body>
    <h2>Laporan Buku Tamu - {{ $month }}/{{ $year }}</h2>
    <h3>Top Pengunjung</h3>
    <ol>
        @foreach($topStudents as $s)
            <li>{{ $s['nama'] }} ({{ $s['nis'] }}) — {{ $s['count'] }} kunjungan</li>
        @endforeach
    </ol>
</body>
</html>
