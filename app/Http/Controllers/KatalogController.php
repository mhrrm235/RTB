<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\SpkAhpSawService;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request, SpkAhpSawService $spk)
    {
        $query = Produk::where('aktif', true);

        if ($request->filled('cari')) {
            $cari = $request->input('cari');
            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', "%{$cari}%")
                    ->orWhere('kode_produk', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $sort = $request->input('urutkan', 'kode');
        match ($sort) {
            'harga_asc' => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'stok_desc' => $query->orderBy('stok', 'desc'),
            default => $query->orderBy('kode_produk', 'asc'),
        };

        $produks = $query->get();
        $kategoris = Produk::where('aktif', true)->whereNotNull('kategori')->distinct()->pluck('kategori');
        $saw = $spk->hitungSaw();
        $skorMap = $saw['rankings']->keyBy(fn ($r) => $r['produk']->id);

        return view('pelanggan.katalog', compact('produks', 'kategoris', 'skorMap'));
    }

    public function show(Produk $produk, SpkAhpSawService $spk)
    {
        $saw = $spk->hitungSaw();
        $rankingItem = $saw['rankings']->firstWhere(fn ($r) => $r['produk']->id === $produk->id);

        return view('pelanggan.produk-detail', compact('produk', 'rankingItem'));
    }
}
