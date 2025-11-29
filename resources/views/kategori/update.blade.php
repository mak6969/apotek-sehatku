<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk Apotek</title>
</head>
<h1>Daftar Kategori</h1>
    <ul>
    @foreach($kategori as $k)
    <li>{{ $k->nama }} ({{ $k->produk->count() }} produk)</li>
    @endforeach
    </ul>
<body>
    
