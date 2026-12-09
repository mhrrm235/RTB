@extends('layouts.app')

@section('title', 'Pesanan Saya — Rudi Tirta Broiler')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-stone-900 mb-6">Riwayat Pesanan Saya</h1>

    <div class="space-y-4">
        @forelse ($transaksis as $trx)
            <div class="bg-white rounded-2xl border border-stone-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="font-bold text-stone-900">{{ $trx->kode_transaksi }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            {{ $trx->status_label }}
                        </span>
                    </div>
                    <div class="text-xs text-stone-500 mt-1">
                        {{ $trx->tanggal_transaksi->format('d M Y H:i') }} &bull; {{ $trx->details->count() }} jenis produk
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-xs text-stone-500">Total Bayar</div>
                        <div class="font-extrabold text-amber-600">Rp {{ number_format((float) $trx->total_bayar, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('pesanan.show', $trx) }}" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-xs font-bold hover:bg-stone-800">
                        Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center text-stone-500">
                Belum ada riwayat pesanan.
            </div>
        @endforelse
    </div>
</div>
@endsection
