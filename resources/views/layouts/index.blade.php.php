@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Produk</h1>
            <a href="{{ route('produk.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Tambah Produk
            </a>
        </div>

        <table class="w-full border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border p-3 text-left">Nama</th>
                    <th class="border p-3 text-left">Harga</th>
                    <th class="border p-3 text-left">Deskripsi</th>
                    <th class="border p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $p->nama }}</td>
                        <td class="border p-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="border p-3">{{ Str::limit($p->deskripsi, 80) }}</td>
                        <td class="border p-3 space-x-2">
                            <a href="{{ route('produk.edit', $p) }}" 
                               class="text-blue-600 hover:underline">Edit</a>

                            <form action="{{ route('produk.destroy', $p) }}" 
                                  method="POST" 
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="border p-3 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection