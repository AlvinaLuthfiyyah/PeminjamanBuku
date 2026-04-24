<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Laporan Peminjaman Buku</h2>

<p>
    Bulan: {{ \Carbon\Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F Y') }}
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Durasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($borrowings as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->book->judul }}</td>
            <td>{{ $b->tanggal_pinjam }}</td>
            <td>{{ $b->durasi }} hari</td>
            <td>{{ $b->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>