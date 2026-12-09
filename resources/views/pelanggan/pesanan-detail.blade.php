@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $transaksi->kode_transaksi)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pesanan.index') }}" class="text-sm text-amber-600 font-semibold hover:underline">&larr; Kembali ke Pesanan Saya</a>
            <h1 class="text-2xl font-bold text-stone-900 mt-1">{{ $transaksi->kode_transaksi }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('transaksi.nota', $transaksi) }}" target="_blank"
                class="px-4 py-2 rounded-xl border border-stone-300 bg-white text-sm font-semibold hover:bg-stone-50">
                Cetak Nota / Bukti Transaksi
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><span class="text-stone-500">Status:</span> <strong class="text-amber-700">{{ $transaksi->status_label }}</strong></div>
            <div><span class="text-stone-500">Tanggal:</span> <strong>{{ $transaksi->tanggal_transaksi->format('d M Y H:i') }}</strong></div>
            <div><span class="text-stone-500">Penerima:</span> <strong>{{ $transaksi->nama_penerima }} ({{ $transaksi->nomor_telepon }})</strong></div>
            <div><span class="text-stone-500">Pembayaran:</span> <strong>{{ $transaksi->metode_pembayaran === 'transfer' ? 'Transfer Bank' : 'Tunai / COD' }}</strong></div>
            <div class="md:col-span-2"><span class="text-stone-500">Alamat:</span> {{ $transaksi->alamat_pengiriman }}</div>
        </div>

        <table class="w-full text-sm text-left border-t border-stone-200 mt-4">
            <thead class="bg-stone-50 text-stone-600">
                <tr>
                    <th class="py-2.5 px-3">Produk</th>
                    <th class="py-2.5 px-3 text-right">Harga</th>
                    <th class="py-2.5 px-3 text-right">Jumlah</th>
                    <th class="py-2.5 px-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($transaksi->details as $d)
                    <tr>
                        <td class="py-2.5 px-3 font-medium">{{ $d->produk->nama_produk ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-right">Rp {{ number_format((float) $d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $d->jumlah }} kg</td>
                        <td class="py-2.5 px-3 text-right font-bold">Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t border-stone-200 font-extrabold text-base">
                    <td colspan="3" class="py-3 px-3 text-right">Total Bayar</td>
                    <td class="py-3 px-3 text-right text-amber-600">Rp {{ number_format((float) $transaksi->total_bayar, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        @if ($transaksi->status === \App\Models\Transaksi::STATUS_MENUNGGU)
            <div class="pt-4 border-t border-stone-200 flex flex-wrap items-center justify-between gap-4">
                <form method="POST" action="{{ route('pesanan.upload-bukti', $transaksi) }}" enctype="multipart/form-data" class="flex items-center gap-2">
                    @csrf
                    <input type="file" name="bukti_pembayaran" accept="image/*" required class="text-xs">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-amber-600 text-white text-xs font-bold hover:bg-amber-700">
                        Unggah Bukti Bayar
                    </button>
                </form>

                <form method="POST" action="{{ route('pesanan.batalkan', $transaksi) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
