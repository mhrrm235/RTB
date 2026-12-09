@extends('layouts.app')

@section('title', 'Keranjang Belanja — Rudi Tirta Broiler')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-stone-900 mb-6">Keranjang Belanja</h1>

    @if (empty($items))
        <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center">
            <p class="text-stone-500 mb-4">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700">
                Lihat Katalog Produk
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-600">
                    <tr>
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4 text-right">Harga/kg</th>
                        <th class="py-3 px-4 text-center">Jumlah (kg)</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($items as $item)
                        <tr>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item['produk']->gambar_url }}" alt="{{ $item['produk']->nama_produk }}" class="w-12 h-12 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <div>
                                        <div class="font-bold text-stone-900">{{ $item['produk']->nama_produk }}</div>
                                        <div class="text-xs text-stone-500">Stok tersedia: {{ $item['produk']->stok }} kg</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format((float) $item['produk']->harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <form method="POST" action="{{ route('keranjang.ubah', $item['produk']) }}" class="flex items-center justify-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $item['produk']->stok }}"
                                        class="w-20 rounded-lg border-stone-300 text-sm text-center">
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-semibold">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right font-bold">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('keranjang.hapus', $item['produk']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6 bg-stone-50 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <div class="text-xs text-stone-500">Total Pembayaran</div>
                    <div class="text-2xl font-extrabold text-amber-600">Rp {{ number_format($total, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('checkout.index') }}" class="px-6 py-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                    Lanjut ke Checkout &rarr;
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
