<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $cart = session('keranjang', []);
        $items = [];
        $total = 0;

        foreach ($cart as $produkId => $qty) {
            $produk = Produk::find($produkId);
            if ($produk && $produk->aktif) {
                $subtotal = (float) $produk->harga * $qty;
                $items[] = [
                    'produk' => $produk,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        return view('pelanggan.keranjang', compact('items', 'total'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        $jumlah = (int) $request->input('jumlah', 1);
        $cart = session('keranjang', []);
        $qtyBaru = ($cart[$produk->id] ?? 0) + $jumlah;

        if ($produk->stok < $qtyBaru) {
            return back()->with('error', "Stok {$produk->nama_produk} tidak mencukupi. Tersedia {$produk->stok} kg.");
        }

        $cart[$produk->id] = $qtyBaru;
        session(['keranjang' => $cart]);

        return back()->with('success', "{$produk->nama_produk} ({$jumlah} kg) ditambahkan ke keranjang.");
    }

    public function ubah(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $jumlah = (int) $request->input('jumlah');
        if ($produk->stok < $jumlah) {
            return back()->with('error', "Stok {$produk->nama_produk} hanya tersisa {$produk->stok} kg.");
        }

        $cart = session('keranjang', []);
        $cart[$produk->id] = $jumlah;
        session(['keranjang' => $cart]);

        return back()->with('success', 'Jumlah pesanan diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $cart = session('keranjang', []);
        unset($cart[$produk->id]);
        session(['keranjang' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
