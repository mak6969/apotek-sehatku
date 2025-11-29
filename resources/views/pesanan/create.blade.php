<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pesanan</title>
</head>
<body>
    <h1>Tambah Pesanan</h1>
    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf
        <label for="nama_pembeli">Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" id="nama_pembeli" required><br><br>

        <label for="produk_id">Produk:</label>
        <select name="produk_id" id="produk_id" required>
            @foreach($produks as $produk)
                <option value="{{ $produk->id }}">{{ $produk->nama }}</option>
            @endforeach
        </select><br><br>

        <label for="jumlah">Jumlah:</label>
        <input type="number" name="jumlah" id="jumlah" min="1" required><br><br>

        <button type="submit">Tambah Pesanan</button>
    </form>
</body>
</html>