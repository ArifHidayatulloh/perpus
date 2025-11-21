<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Summary</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .title { font-weight: bold; font-size: 16px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="title">Laporan Bulanan - {{ $month }}/{{ $year }}</div>
    <div>Total Peminjaman: {{ $totalLoans ?? 0 }}</div>
    <div>Total Denda: Rp {{ number_format($totalFines ?? 0, 0, ',', '.') }}</div>

    <h4>Top Buku</h4>
    <ol>
        @foreach(($topBooks ?? []) as $bookId => $count)
            <li>{{ $bookId }} - {{ $count }}</li>
        @endforeach
    </ol>
</body>
</html>
