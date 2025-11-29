<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-12">

    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-6">
            <h1 class="text-3xl font-bold">Edit Produk</h1>
        </div>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" class="space-y-6"> 
                @csrf
                @method('PUT')  <!-- Penting untuk update method -->

                <!-- Nama Produk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                           class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror"
                           placeholder="Masukkan nama produk"
                           required>
                    @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0"
                           class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('harga') border-red-500 @enderror"
                           placeholder="Contoh: 250000"
                           required>
                    @error('harga') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="kategori_id"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('kategori_id') border-red-500 @enderror">
                        <option value="">-- Pilih Kategori (Opsional) --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="5"
                              class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Jelaskan produk ini...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

            
                <!-- Gambar -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Produk</label>
                     @if($produk->gambar)
                        <div class="mb-4">
                            <img src="{{ asset('storage/gambar/produk/' . basename($produk->gambar)) }}" alt="Gambar Produk" class="w-32 h-32 object-cover rounded-lg border">
                            <p class="mt-1 text-sm text-gray-500">Gambar saat ini. Upload baru untuk mengganti.</p>
                        </div>
                    @endif
                    <input type="file" name="gambar"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('gambar') border-red-500 @enderror"
                            accept="image/*">
                    <p class="mt-1 text-sm text-gray-500">Format: JPG, PNG, GIF. Maksimal 2MB. Biarkan kosong jika tidak ingin ganti.</p>
                     @error('gambar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <!-- Tombol -->
                <div class="flex gap-4 pt-6">
                    <button type="submit"
                            class="px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow">
                        Update Produk
                    </button>
                    <a href="{{ route('admin.produk.index') }}"  <!-- Perbaiki: gunakan admin.produk.index -->
                       class="px-8 py-3 bg-gray-500 text-white font-bold rounded-lg hover:bg-gray-600 transition shadow">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>