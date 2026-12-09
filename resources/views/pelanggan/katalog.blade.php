@extends('layouts.app')

@section('title', 'Katalog Produk — Rudi Tirta Broiler')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-stone-900">Katalog Produk Ayam Filet</h1>
        <p class="text-sm text-stone-600 mt-1">Pilih potongan ayam filet sesuai kebutuhan kuliner atau usaha Anda.</p>
    </div>

    <form method="GET" action="{{ route('katalog.index') }}" class="bg-white p-4 rounded-2xl border border-stone-200 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau kode produk..."
            class="rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">

        <select name="kategori" class="rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="">Semua Kategori</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
            @endforeach
        </select>

        <select name="urutkan" class="rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="kode" @selected(request('urutkan') === 'kode')>Urutkan: Kode (A1 - A7)</option>
            <option value="harga_asc" @selected(request('urutkan') === 'harga_asc')>Harga Terendah</option>
            <option value="harga_desc" @selected(request('urutkan') === 'harga_desc')>Harga Tertinggi</option>
            <option value="stok_desc" @selected(request('urutkan') === 'stok_desc')>Stok Terbanyak</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
            Terapkan Filter
        </button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($produks as $produk)
            @php $rank = $skorMap->get($produk->id); @endphp
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm flex flex-col">
                <div class="h-48 bg-amber-50 relative overflow-hidden">
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                    @if ($rank)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-amber-600 text-white text-xs font-bold">
                            Peringkat #{{ $rank['peringkat'] }} (V={{ number_format($rank['nilai_v'], 4) }})
                        </span>
                    @endif
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $produk->stok > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $produk->stok > 0 ? $produk->stok . ' kg' : 'Habis' }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="text-xs text-stone-500">{{ $produk->kode_produk }} &bull; {{ $produk->kategori }}</div>
                    <a href="{{ route('produk.show', $produk) }}" class="font-bold text-lg text-stone-900 hover:text-amber-600 mt-0.5">
                        {{ $produk->nama_produk }}
                    </a>
                    <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $produk->deskripsi }}</p>
                    <div class="mt-auto pt-4 flex items-center justify-between">
                        <span class="text-lg font-extrabold text-amber-600">
                            Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}/kg
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('produk.show', $produk) }}" class="px-3 py-2 rounded-xl border border-stone-300 text-xs font-semibold hover:bg-stone-50">
                                Detail
                            </a>
                            <form method="POST" action="{{ route('keranjang.tambah', $produk) }}">
                                @csrf
                                <button type="submit" @disabled($produk->stok <= 0)
                                    class="px-3 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 disabled:bg-stone-300 text-white text-xs font-bold">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-stone-500">
                Produk ayam filet tidak ditemukan.
            </div>
        @endforelse
    </div>
</div>
@endsection
