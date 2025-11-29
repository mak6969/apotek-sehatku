<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan</title>
</head>
<body>
    <h1>Edit Pesanan</h1>
    <a href="{{ route('pesanan.index') }}">Kembali ke Daftar Pesanan</a>
    <br><br>
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" value="{{ old('nama_pembeli', $pesanan->nama_pembeli) }}" required><br><br>

        <label>Produk:</label>
        <select name="produk_id" required>
            <option value="">-- Pilih Produk --</option>
            @foreach($produks as $produk)
                <option value="{{ $produk->id }}" {{ old('produk_id', $pesanan->produk_id) == $produk->id ? 'selected' : '' }}>
                    {{ $produk->nama }}
                </option>
            @endforeach
        </select><br><br>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" required><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>