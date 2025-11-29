<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan dulu kalau mau isi ulang
        Produk::truncate();

        $data = [
            // OBAT
            ["Paracetamol", 8000, "gambar/paracetamol.jpeg", "Obat"],
            ["Madu", 25000, "gambar/madu.jpeg", "Obat"],
            ["Obat Sirup", 15000, "gambar/obatsirup.jpeg", "Obat"],
            ["Koolfever", 23000, "gambar/coolfeve.jpeg", "Obat"],
            ["Alkohol", 10000, "gambar/alkohol.jpeg", "Obat"],

            // VITAMIN
            ["Vitamin C", 15000, "gambar/vitaminc.jpeg", "Vitamin"],
            
            // ALAT KESEHATAN
            ["Masker Medis", 20000, "gambar/masker.jpeg", "Alat Kesehatan"],
            ["Perban Luka", 10000, "gambar/perban.jpeg", "Alat Kesehatan"],
            ["Termometer", 32000, "gambar/termometer.jpeg", "Alat Kesehatan"],
            ["Jarum Suntik", 50000, "gambar/jarum.jpeg", "Alat Kesehatan"],
            ["Kursi Roda", 2000000, "gambar/Kursiroda.jpeg", "Alat Kesehatan"],
            ["Sarung Tangan Medis", 10000, "gambar/sarungtangan.jpeg", "Alat Kesehatan"],
            ["Tensimeter", 60000, "gambar/tensimeter.jpeg", "Alat Kesehatan"],
            ["Test Pack", 30000, "gambar/tespek.jpeg", "Alat Kesehatan"],
            ["Timbangan Digital", 85000, "gambar/timbanganbadan.jpeg", "Alat Kesehatan"],
            ["Glukometer", 150000, "gambar/glukometer.jpeg", "Alat Kesehatan"],
            ["Hand Sanitizer", 20000, "gambar/handsenitizer.jpeg", "Alat Kesehatan"],
            ["Nebulizer", 1700000, "gambar/nebulizer.jpeg", "Alat Kesehatan"],
            ["Plaster", 10000, "gambar/plaster.jpeg", "Alat Kesehatan"],
            ["Stetoskop", 400000, "gambar/stetoskop.jpeg", "Alat Kesehatan"],
        ];

        foreach ($data as $item) {
            [$nama, $harga, $gambar, $kategoriNama] = $item;

            $kategori = Kategori::where('nama', $kategoriNama)->first();

            Produk::create([
                'nama' => $nama,
                'harga' => $harga,
                'deskripsi' => "Stok tersedia - $nama", // bisa diganti nanti
                'kategori_id' => $kategori?->id,
                'gambar' => $gambar, // kalau kolom gambar belum ada, hapus baris ini dulu
            ]);
        }
    }
}