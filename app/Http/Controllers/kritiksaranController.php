<?php

namespace App\Http\Controllers;

use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller
{
    public function index()
    {
        $kritik_sarans = KritikSaran::all();
        return view('kritik_saran.index', compact('kritik_sarans'));
    }

    public function create()
    {
        return view('kritik_saran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'pesan' => 'required'
        ]);
        KritikSaran::create($request->all());
        return redirect()->route('kritik-saran.index')->with('success', 'Pesan berhasil dikirim');
    }

    public function destroy(KritikSaran $kritik_saran)
    {
        $kritik_saran->delete();
        return redirect()->route('kritik-saran.index')->with('success', 'Pesan berhasil dihapus');
    }
}