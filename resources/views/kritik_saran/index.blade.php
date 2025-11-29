<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kritik & Saran</title>
</head>
<body>
<h1>Daftar Kritik & Saran</h1>
<a href="{{ route('kritik-saran.create') }}">Tambah Pesan</a>
<br><br>
<table border="1">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kritik_sarans as $pesan)
        <tr>
            <td>{{ $pesan->nama }}</td>
            <td>{{ $pesan->email }}</td>
            <td>{{ $pesan->pesan }}</td>
            <td>
                <form action="{{ route('kritik-saran.destroy', $pesan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus pesan ini?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>