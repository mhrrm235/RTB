<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanCetakController extends Controller
{
    public function nota(Transaksi $transaksi)
    {
        $user = Auth::user();
        if (! $user || ($transaksi->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403);
        }

        $transaksi->load('details.produk', 'user');

        return view('cetak.nota', compact('transaksi'));
    }

    public function laporanPenjualan(Request $request)
    {
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $transaksis = Transaksi::with(['user', 'details.produk'])
            ->when($dari, fn ($q) => $q->whereDate('tanggal_transaksi', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal_transaksi', '<=', $sampai))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('tanggal_transaksi')
            ->get();

        $valid = $transaksis->where('status', '!=', Transaksi::STATUS_DIBATALKAN);
        $totalKg = $valid->sum(fn ($trx) => $trx->details->sum('jumlah'));
        $totalPendapatan = $valid->sum('total_bayar');

        return view('cetak.laporan-penjualan', compact('transaksis', 'dari', 'sampai', 'status', 'totalKg', 'totalPendapatan'));
    }
}
