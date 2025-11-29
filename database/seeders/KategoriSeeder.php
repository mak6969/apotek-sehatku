<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            ['nama' => 'Obat Bebas'],
            ['nama' => 'Obat Keras'],
            ['nama' => 'Obat Herbal'],
            ['nama' => 'Alat Kesehatan'],
            ['nama' => 'Suplemen'],
            ['nama' => 'Kosmetik'],
        ]);
    }
}