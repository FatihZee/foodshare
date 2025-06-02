<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard</title>
    <style>
        body { font-family: sans-serif; }
        h1, h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Laporan Dashboard Admin</h1>

    <h3>Ringkasan</h3>
    <ul>
        <li>Total Review: {{ $dataReview }}</li>
        <li>Total Kategori: {{ $dataKategori }}</li>
        <li>Total Artikel: {{ $dataArtikel }}</li>
        <li>Total Klaim: {{ $dataClaim }}</li>
    </ul>

    <h3>Data Donasi</h3>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataDonasi as $item)
            <tr>
                <td>{{ $item->status }}</td>
                <td>{{ $item->total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Data Pengguna</h3>
    <table>
        <thead>
            <tr>
                <th>Role</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataPengguna as $item)
            <tr>
                <td>{{ $item->role }}</td>
                <td>{{ $item->total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
