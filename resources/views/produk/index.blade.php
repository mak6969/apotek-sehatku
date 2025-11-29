<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="container mx-auto px-6 py-10">
    <h1 class="text-4xl font-bold text-indigo-700 mb-8">Daftar Produk (Admin)</h1>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Tambah Produk -->
    <a href="{{ route('admin.produk.create') }}" 
       class="inline-block mb-8 px-8 py-4 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 shadow-lg">
        + Tambah Produk Baru
    </a>

    <!-- Tabel Produk -->
    <div class="bg-white rounded-xl shadow-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Gambar</th>
                    <th class="px-6 py-4 text-left">Nama Produk</th>
                    <th class="px-6 py-4 text-left">Kategori</th>
                    <th class="px-6 py-4 text-left">Harga</th>
                    <th class="px-6 py-4 text-left">Dibuat</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($produks as $i => $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $i + 1 }}</td>
                    <td class="px-6 py-4">
                        @if($p->gambar)
                            <img src="{{ asset($p->gambar) }}" class="w-16 h-16 object-cover rounded-lg shadow">
                        @else
                            <div class="bg-gray-200 border-2 border-dashed rounded-lg w-16 h-16"></div>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-semibold">{{ $p->nama }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">
                            {{ $p->kategori?->nama ?? 'Tanpa Kategori' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-green-600">
                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $p->created_at->format('d-m-Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-center space-x-4">
                        <!-- Untuk TOMBOL EDIT  -->
                        <a href="{{ route('admin.produk.edit', $p) }}" 
                           class="text-blue-600 hover:text-blue-800 font-bold">Edit</a>

                        <!-- Untuk TOMBOL HAPUS -->
                        <form action="{{ route('admin.produk.destroy', $p) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin hapus {{ $p->nama }}?')"
                                    class="text-red-600 hover:text-red-800 font-bold">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-gray-500">
                        Belum ada produk. 
                        <a href="{{ route('admin.produk.create') }}" class="text-blue-600 underline">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10 text-center">
        <a href="{{ url('/') }}" class="text-indigo-600 hover:underline text-lg font-medium">
            Kembali ke Halaman Depan Apotek
        </a>
    </div>
</div>

</body>
</html>