<?php

namespace App\Providers;

use App\View\Composers\ProdukComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Semua view di resources/views/produk/**/*.blade.php akan otomatis dapat $kategoris
        //View::composer('produk.*', ProdukComposer::class);

        // Kalau mau lebih spesifik:
        // View::composer(['produk.create', 'produk.edit'], ProdukComposer::class);
    }
}