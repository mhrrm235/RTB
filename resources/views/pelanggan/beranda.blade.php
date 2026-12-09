@extends('layouts.app')

@section('title', 'Beranda — Rudi Tirta Broiler')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-amber-600 via-amber-700 to-stone-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-amber-100 text-xs font-semibold mb-4">
                    Pemotongan Ayam Rudi Tirta Broiler (RTB)
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Ayam Filet Segar Berkualitas dengan Rekomendasi Cerdas AHP &amp; SAW
                </h1>
                <p class="mt-4 text-amber-100 text-base sm:text-lg max-w-xl">
                    Pesan ayam filet ritel maupun grosir secara online dengan informasi stok real-time dan sistem pendukung keputusan objektif berdasarkan Harga, Kualitas, Kesegaran, Berat, dan Ketersediaan Stok.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('rekomendasi.index') }}" class="px-5 py-3 rounded-xl bg-white text-amber-700 font-bold text-sm hover:bg-amber-50 transition shadow">
                        Lihat Rekomendasi Terbaik (SPK)
                    </a>
                    <a href="{{ route('katalog.index') }}" class="px-5 py-3 rounded-xl bg-amber-800/60 border border-white/25 text-white font-semibold text-sm hover:bg-amber-800 transition">
                        Jelajahi Katalog Produk
                    </a>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-6">
                <div class="text-xs uppercase tracking-wider text-amber-200 font-semibold mb-3">
                    Top 3 Rekomendasi Ayam Filet Hari Ini (Metode SAW)
                </div>
                <div class="space-y-3">
                    @foreach ($topRekomendasi as $item)
                        <div class="bg-white text-stone-800 rounded-xl p-4 flex items-center justify-between gap-4 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 font-extrabold flex items-center justify-center text-sm">
                                    #{{ $item['peringkat'] }}
                                </div>
                                <div>
                                    <div class="font-bold text-sm">{{ $item['produk']->nama_produk }}</div>
                                    <div class="text-xs text-stone-500">
                                        Rp {{ number_format((float) $item['produk']->harga, 0, ',', '.') }}/kg &bull; Stok: {{ $item['produk']->stok }} kg
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-stone-500">Skor V</div>
                                <div class="font-extrabold text-amber-600">{{ number_format($item['nilai_v'], 4) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Produk Ringkas --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-stone-900">Katalog Produk Ayam Filet RTB</h2>
                <p class="text-stone-600 text-sm mt-1">Stok terintegrasi real-time dan siap dipesan kapan saja.</p>
            </div>
            <a href="{{ route('katalog.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                Lihat Semua Produk &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($produks as $produk)
                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-48 bg-amber-50 relative overflow-hidden">
                        <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/90 text-stone-800 text-xs font-bold shadow-sm">
                            {{ $produk->kode_produk }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $produk->stok > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $produk->stok > 0 ? 'Stok: ' . $produk->stok . ' kg' : 'Stok Habis' }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs text-amber-700 font-semibold">{{ $produk->kategori ?? 'Ayam Filet' }}</div>
                        <h3 class="font-bold text-lg text-stone-900 mt-0.5">{{ $produk->nama_produk }}</h3>
                        <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $produk->deskripsi }}</p>

                        <div class="grid grid-cols-3 gap-2 my-4 text-center bg-stone-50 rounded-xl p-2.5 text-xs">
                            <div>
                                <div class="text-stone-400">Kualitas</div>
                                <div class="font-bold text-stone-800">{{ $produk->nilai_kualitas }}/5</div>
                            </div>
                            <div>
                                <div class="text-stone-400">Kesegaran</div>
                                <div class="font-bold text-stone-800">{{ $produk->nilai_kesegaran }}/5</div>
                            </div>
                            <div>
                                <div class="text-stone-400">Berat</div>
                                <div class="font-bold text-stone-800">{{ $produk->berat }} gr</div>
                            </div>
                        </div>

                        <div class="mt-auto flex items-center justify-between pt-3 border-t border-stone-100">
                            <div>
                                <div class="text-xs text-stone-400">Harga</div>
                                <div class="text-lg font-extrabold text-amber-600">
                                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}<span class="text-xs font-normal text-stone-500">/kg</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('keranjang.tambah', $produk) }}">
                                @csrf
                                <button type="submit" @disabled($produk->stok <= 0)
                                    class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 disabled:bg-stone-300 text-white text-xs font-bold transition">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
