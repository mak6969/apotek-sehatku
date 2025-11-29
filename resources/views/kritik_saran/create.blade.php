<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pesan</title>
</head>
<body>
<h1>Tambah Kritik & Saran</h1>
<form action="{{ route('kritik-saran.store') }}" method="POST">
    @csrf
    <label>Nama:</label>
    <input type="text" name="nama" required><br>
    <label>Email:</label>
    <input type="email" name="email" required><br>
    <label>Pesan:</label>
    <textarea name="pesan" required></textarea><br>
    <button type="submit">Kirim</button>
</form>
</body>
</html>