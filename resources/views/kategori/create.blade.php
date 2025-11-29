<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
</head>
<body>
<h1>Tambah Kategori</h1>
<form action="{{ route('kategori.store') }}" method="POST">
    @csrf
    <label>Nama Kategori:</label>
    <input type="text" name="nama" required>
    <button type="submit">Simpan</button>
</form>
</body>
</html>