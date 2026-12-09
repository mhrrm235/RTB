<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\SpkAhpSawService;

class BerandaController extends Controller
{
    public function index(SpkAhpSawService $spk)
    {
        $saw = $spk->hitungSaw();
        $topRekomendasi = $saw['rankings']->take(3);
        $produks = Produk::where('aktif', true)->orderBy('kode_produk')->get();

        return view('pelanggan.beranda', compact('topRekomendasi', 'produks', 'saw'));
    }
}
