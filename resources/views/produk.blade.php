<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - Toko Kita</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #222; }
        h1 { color: #0b3d3d; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; vertical-align: top; }
        td:nth-child(5), td:nth-child(6) { white-space: nowrap; }
        th { background: #0b3d3d; color: #fff; }
        tr:nth-child(even) { background: #f3f8f8; }
    </style>
</head>
<body>
    <h1>Daftar Produk Toko Kita</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        @foreach ($produks as $produk)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $produk->nama }}</td>
            <td>{{ $produk->kategori->nama ?? '-' }}</td>
            <td>{{ $produk->deskripsi }}</td>
            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
            <td>{{ $produk->stok }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>