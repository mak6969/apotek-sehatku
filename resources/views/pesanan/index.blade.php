<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk Apotek</title>
</head>
<body>
    <h1>Daftar Pesanan</h1>
<table border="1" cellpadding="10">
<tr>
    <th>Nama Pelanggan</th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Total Harga</th>
    <th>Status</th>
</tr>
@foreach($pesanan as $p)
<tr>
    <td>{{ $p->nama_pelanggan }}</td>
    <td>{{ $p->produk->nama ?? '-' }}</td>
    <td>{{ $p->jumlah }}</td>
    <td>{{ $p->total_harga }}</td>
    <td>{{ $p->status }}</td>
</tr>
@endforeach
</table>
</body>
</html>
