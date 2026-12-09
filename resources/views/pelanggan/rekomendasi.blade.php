@extends('layouts.app')

@section('title', 'Rekomendasi SPK (AHP & SAW) — Rudi Tirta Broiler')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div>
        <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold mb-2">
            Sistem Pendukung Keputusan (SPK)
        </span>
        <h1 class="text-3xl font-extrabold text-stone-900">Rekomendasi Produk Ayam Filet Terbaik (AHP &amp; SAW)</h1>
        <p class="text-stone-600 text-sm mt-1 max-w-3xl">
            Pemeringkatan produk ayam filet dilakukan secara objektif menggunakan bobot kriteria hasil <strong>Analytic Hierarchy Process (AHP)</strong> dan normalisasi peringkat <strong>Simple Additive Weighting (SAW)</strong>.
        </p>
    </div>

    {{-- Tabel Peringkat Utama (Tabel 3.12) --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-bold text-lg text-stone-900">Hasil Pemeringkatan Rekomendasi Produk Ayam Filet</h2>
            <span class="text-xs font-semibold px-3 py-1 rounded-full {{ ($ahp['isConsistent'] ?? false) ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                CR AHP = {{ number_format($ahp['cr'] ?? 0, 4) }} ({{ ($ahp['isConsistent'] ?? false) ? 'KONSISTEN <= 0,1' : 'TIDAK KONSISTEN' }})
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-600 border-b border-stone-200">
                    <tr>
                        <th class="py-3 px-4">Peringkat</th>
                        <th class="py-3 px-4">Kode</th>
                        <th class="py-3 px-4">Nama Produk Ayam Filet</th>
                        <th class="py-3 px-4 text-right">Harga</th>
                        <th class="py-3 px-4 text-center">Kualitas</th>
                        <th class="py-3 px-4 text-center">Kesegaran</th>
                        <th class="py-3 px-4 text-right">Stok</th>
                        <th class="py-3 px-4 text-right">Nilai Preferensi (V)</th>
                        <th class="py-3 px-4">Status Rekomendasi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($saw['rankings'] as $row)
                        <tr class="{{ $row['peringkat'] === 1 ? 'bg-amber-50/60' : '' }}">
                            <td class="py-3 px-4 font-extrabold text-stone-900">#{{ $row['peringkat'] }}</td>
                            <td class="py-3 px-4 font-mono text-xs">{{ $row['produk']->kode_produk }}</td>
                            <td class="py-3 px-4 font-bold text-stone-900">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $row['produk']->gambar_url }}" alt="{{ $row['produk']->nama_produk }}" class="w-12 h-12 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <span>{{ $row['produk']->nama_produk }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format((float) $row['produk']->harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">{{ $row['produk']->nilai_kualitas }}/5</td>
                            <td class="py-3 px-4 text-center">{{ $row['produk']->nilai_kesegaran }}/5</td>
                            <td class="py-3 px-4 text-right">{{ $row['produk']->stok }} kg</td>
                            <td class="py-3 px-4 text-right font-extrabold text-amber-600">{{ number_format($row['nilai_v'], 4) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    {{ $row['status_rekomendasi'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('keranjang.tambah', $row['produk']) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold">
                                        + Pesan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Transparansi Bobot Kriteria AHP & Matriks Normalisasi SAW --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
            <h3 class="font-bold text-base text-stone-900 mb-4">Bobot Prioritas Kriteria (Metode AHP)</h3>
            <div class="space-y-3">
                @foreach ($saw['kriterias'] as $idx => $k)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }} ({{ strtoupper($k->jenis) }})</span>
                            <span class="font-bold text-amber-600">{{ number_format((float) $k->bobot, 4) }} ({{ number_format((float) $k->bobot * 100, 2) }}%)</span>
                        </div>
                        <div class="w-full bg-stone-100 rounded-full h-2">
                            <div class="bg-amber-600 h-2 rounded-full" style="width: {{ min(100, (float) $k->bobot * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm overflow-x-auto">
            <h3 class="font-bold text-base text-stone-900 mb-4">Matriks Ternormalisasi SAW (R)</h3>
            <table class="w-full text-xs text-left">
                <thead class="bg-stone-50 text-stone-600 border-b">
                    <tr>
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2 text-right">R1</th>
                        <th class="py-2 px-2 text-right">R2</th>
                        <th class="py-2 px-2 text-right">R3</th>
                        <th class="py-2 px-2 text-right">R4</th>
                        <th class="py-2 px-2 text-right">R5</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-mono">
                    @foreach ($saw['rankings'] as $row)
                        <tr>
                            <td class="py-2 px-2 font-bold">{{ $row['produk']->kode_produk }}</td>
                            <td class="py-2 px-2 text-right">{{ number_format($row['r']['C1'] ?? 0, 4) }}</td>
                            <td class="py-2 px-2 text-right">{{ number_format($row['r']['C2'] ?? 0, 4) }}</td>
                            <td class="py-2 px-2 text-right">{{ number_format($row['r']['C3'] ?? 0, 4) }}</td>
                            <td class="py-2 px-2 text-right">{{ number_format($row['r']['C4'] ?? 0, 4) }}</td>
                            <td class="py-2 px-2 text-right">{{ number_format($row['r']['C5'] ?? 0, 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
