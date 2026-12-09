<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananPelangganController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('details.produk')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal_transaksi')
            ->get();

        return view('pelanggan.pesanan-index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $transaksi->load('details.produk', 'user');

        return view('pelanggan.pesanan-detail', compact('transaksi'));
    }

    public function uploadBukti(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti-bayar', 'public');
        $transaksi->update(['bukti_pembayaran' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function batalkan(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== Auth::id()) {
            abort(403);
        }

        if ($transaksi->status !== Transaksi::STATUS_MENUNGGU) {
            return back()->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan.');
        }

        $transaksi->batalkanDanKembalikanStok();

        return back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
    }
}
