<?php

namespace App\View\Composers;

use App\Models\Kategori;
use Illuminate\View\View;

class ProdukComposer
{
    public function compose(View $view)
    {
        // Otomatis kirim $kategoris ke SEMUA view di folder produk/*
        $view->with('kategoris', Kategori::orderBy('nama')->get());
    }
}