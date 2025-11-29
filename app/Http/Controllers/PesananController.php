<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('produk')->get();
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('pesanan.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required',
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        Pesanan::create($request->all());

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan');
    }
}