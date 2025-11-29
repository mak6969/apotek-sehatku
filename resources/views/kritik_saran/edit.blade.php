<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesan</title>
</head>
<body>
    <h1>Edit Pesan</h1>
    <form action="{{ route('kritik-saran.update', $kritikSaran->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama:</label>
        <input type="text" name="nama" value="{{ $kritikSaran->nama }}" required>
        <br>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $kritikSaran->email }}" required>
        <br>
        <label>Pesan:</label>
        <textarea name="pesan" required>{{ $kritikSaran->pesan }}</textarea>
        <br>
        <button type="submit">Update</button>
    </form>
</body>
</html>