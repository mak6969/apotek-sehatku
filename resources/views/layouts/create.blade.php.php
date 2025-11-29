@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full border rounded px-3 py-2 @error('nama') border-red-500 @enderror">
                @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Harga</label>
                <input type="number" name="harga" value="{{ old('harga') }}"
                       class="w-full border rounded px-3 py-2 @error('harga') border-red-500 @enderror">
                @error('harga') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                          class="w-full border rounded px-3 py-2">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" 
                        class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Simpan
                </button>
                <a href="{{ route('produk.index') }}" 
                   class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection