@extends('layouts.app')

@section('title', $produk->nama_produk . ' — Rudi Tirta Broiler')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('katalog.index') }}" class="text-sm text-amber-600 font-semibold hover:underline">&larr; Kembali ke Katalog</a>

    <div class="mt-6 bg-white rounded-2xl border border-stone-200 p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-amber-50 rounded-2xl overflow-hidden">
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-72 object-cover rounded-2xl shadow-sm">
        </div>

        <div class="flex flex-col">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 text-xs font-bold">{{ $produk->kode_produk }}</span>
                @if ($rankingItem)
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                        Peringkat #{{ $rankingItem['peringkat'] }} SPK &bull; {{ $rankingItem['status_rekomendasi'] }}
                    </span>
                @endif
            </div>

            <h1 class="text-2xl font-extrabold text-stone-900 mt-3">{{ $produk->nama_produk }}</h1>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">
                Rp {{ number_format((float) $produk->harga, 0, ',', '.') }} <span class="text-sm font-normal text-stone-500">/ kg</span>
            </div>

            <p class="text-sm text-stone-600 mt-4 leading-relaxed">{{ $produk->deskripsi }}</p>

            <div class="mt-6 space-y-2 text-sm border-t border-stone-100 pt-4">
                <div class="flex justify-between">
                    <span class="text-stone-500">Kualitas (C2):</span>
                    <span class="font-semibold">{{ \App\Models\Produk::labelKualitas($produk->nilai_kualitas) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Kesegaran (C3):</span>
                    <span class="font-semibold">{{ \App\Models\Produk::labelKesegaran($produk->nilai_kesegaran) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Berat Kemasan (C4):</span>
                    <span class="font-semibold">{{ $produk->berat }} gram</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Stok Tersedia (C5):</span>
                    <span class="font-bold {{ $produk->stok > 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $produk->stok }} kg</span>
                </div>
                @if ($rankingItem)
                    <div class="flex justify-between">
                        <span class="text-stone-500">Nilai Preferensi SAW (V):</span>
                        <span class="font-bold text-amber-600">{{ number_format($rankingItem['nilai_v'], 4) }}</span>
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('keranjang.tambah', $produk) }}" class="mt-6 flex items-center gap-3">
                @csrf
                <input type="number" name="jumlah" value="1" min="1" max="{{ max(1, $produk->stok) }}"
                    class="w-24 rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                <button type="submit" @disabled($produk->stok <= 0)
                    class="flex-1 px-5 py-3 rounded-xl bg-amber-600 hover:bg-amber-700 disabled:bg-stone-300 text-white font-bold text-sm transition">
                    {{ $produk->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
