@extends('layouts.app')

@section('title', 'Checkout Pesanan — Rudi Tirta Broiler')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-stone-900 mb-6">Checkout Pesanan</h1>

    <form method="POST" action="{{ route('checkout.proses') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 p-6 space-y-4">
            <h2 class="font-bold text-lg text-stone-900">Informasi Pengiriman &amp; Pembayaran</h2>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Penerima</label>
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $user->name) }}" required
                    class="w-full rounded-xl border-stone-300 text-sm">
                @error('nama_penerima') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" required
                    class="w-full rounded-xl border-stone-300 text-sm">
                @error('nomor_telepon') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat Pengiriman Lengkap</label>
                <textarea name="alamat_pengiriman" rows="3" required class="w-full rounded-xl border-stone-300 text-sm">{{ old('alamat_pengiriman', $user->alamat) }}</textarea>
                @error('alamat_pengiriman') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="w-full rounded-xl border-stone-300 text-sm">
                    <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer Bank (BCA / BRI / Mandiri)</option>
                    <option value="tunai_cod" @selected(old('metode_pembayaran') === 'tunai_cod')>Tunai / Bayar di Tempat (COD)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Bukti Pembayaran (Opsional, bisa diunggah nanti)</label>
                <input type="file" name="bukti_pembayaran" accept="image/*" class="w-full text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catatan Tambahan</label>
                <textarea name="catatan" rows="2" class="w-full rounded-xl border-stone-300 text-sm" placeholder="Contoh: Potong dadu kecil, kirim pagi...">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-6 h-fit space-y-4">
            <h2 class="font-bold text-lg text-stone-900">Ringkasan Pesanan</h2>
            <div class="divide-y divide-stone-100 text-sm">
                @foreach ($items as $item)
                    <div class="py-2.5 flex justify-between gap-2">
                        <div>
                            <div class="font-semibold">{{ $item['produk']->nama_produk }}</div>
                            <div class="text-xs text-stone-500">{{ $item['jumlah'] }} kg &times; Rp {{ number_format((float) $item['produk']->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="font-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-stone-200 pt-4 flex justify-between items-center">
                <span class="font-semibold text-stone-600">Total Bayar</span>
                <span class="text-xl font-extrabold text-amber-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                Buat Pesanan Sekarang
            </button>
        </div>
    </form>
</div>
@endsection
