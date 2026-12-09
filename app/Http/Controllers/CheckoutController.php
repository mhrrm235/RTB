<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('keranjang', []);
        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja masih kosong.');
        }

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

        $user = Auth::user();

        return view('pelanggan.checkout', compact('items', 'total', 'user'));
    }

    public function proses(Request $request)
    {
        $cart = session('keranjang', []);
        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:25'],
            'alamat_pengiriman' => ['required', 'string'],
            'metode_pembayaran' => ['required', 'in:transfer,tunai_cod'],
            'bukti_pembayaran' => ['nullable', 'image', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-bayar', 'public');
        }

        try {
            $transaksi = DB::transaction(function () use ($cart, $validated, $buktiPath) {
                $totalBayar = 0;
                $detailRows = [];

                foreach ($cart as $produkId => $qty) {
                    $produk = Produk::where('id', $produkId)->lockForUpdate()->first();
                    if (! $produk || ! $produk->aktif) {
                        throw new RuntimeException('Produk tidak ditemukan atau sudah tidak aktif.');
                    }

                    if ($produk->stok < $qty) {
                        throw new RuntimeException("Stok {$produk->nama_produk} tidak mencukupi. Tersisa {$produk->stok} kg, silakan sesuaikan pesanan.");
                    }

                    $subtotal = (float) $produk->harga * $qty;
                    $totalBayar += $subtotal;

                    $detailRows[] = [
                        'produk' => $produk,
                        'harga_satuan' => (float) $produk->harga,
                        'jumlah' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $transaksi = Transaksi::create([
                    'kode_transaksi' => Transaksi::generateKodeTransaksi(),
                    'tanggal_transaksi' => now(),
                    'user_id' => Auth::id(),
                    'nama_penerima' => $validated['nama_penerima'],
                    'nomor_telepon' => $validated['nomor_telepon'],
                    'alamat_pengiriman' => $validated['alamat_pengiriman'],
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'bukti_pembayaran' => $buktiPath,
                    'total_bayar' => $totalBayar,
                    'status' => Transaksi::STATUS_MENUNGGU,
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                foreach ($detailRows as $row) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id' => $row['produk']->id,
                        'harga_satuan' => $row['harga_satuan'],
                        'jumlah' => $row['jumlah'],
                        'subtotal' => $row['subtotal'],
                    ]);

                    // Kurangi stok secara otomatis
                    $row['produk']->decrement('stok', $row['jumlah']);
                }

                return $transaksi;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        session()->forget('keranjang');

        return redirect()->route('pesanan.show', $transaksi)
            ->with('success', 'Pesanan berhasil dibuat! Stok produk telah diperbarui secara otomatis.');
    }
}
