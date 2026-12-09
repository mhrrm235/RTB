<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Peringkat Rekomendasi Produk Ayam Filet Terbaik (AHP &amp; SAW)</x-slot>
        <div class="rtb-table-wrap">
            <table class="rtb-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Kode</th>
                        <th>Produk Ayam Filet</th>
                        <th style="text-align: right;">Harga</th>
                        <th style="text-align: right;">Stok</th>
                        <th style="min-width: 140px;">Nilai Preferensi (V)</th>
                        <th>Status Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->rankings as $row)
                        <tr class="{{ $row['peringkat'] === 1 ? 'rtb-row-highlight' : '' }}">
                            <td style="font-weight: 800;">
                                <x-filament::badge :color="$row['peringkat'] === 1 ? 'warning' : ($row['peringkat'] <= 3 ? 'success' : 'gray')">
                                    #{{ $row['peringkat'] }}
                                </x-filament::badge>
                            </td>
                            <td style="font-family: monospace; font-weight: 600;">{{ $row['produk']->kode_produk }}</td>
                            <td style="font-weight: 600;">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <img src="{{ $row['produk']->gambar_url }}" alt="{{ $row['produk']->nama_produk }}" style="width: 44px; height: 34px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb;">
                                    <span>{{ $row['produk']->nama_produk }}</span>
                                </div>
                            </td>
                            <td style="text-align: right;">Rp {{ number_format((float) $row['produk']->harga, 0, ',', '.') }}</td>
                            <td style="text-align: right;">{{ $row['produk']->stok }} kg</td>
                            <td>
                                <div style="font-weight: 700; color: #d97706;">{{ number_format($row['nilai_v'], 4) }}</div>
                                <div class="rtb-progress-bg">
                                    <div class="rtb-progress-fill" style="width: {{ min(100, $row['nilai_v'] * 100) }}%;"></div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeColor = match ($row['badge_color']) {
                                        'emerald', 'green' => 'success',
                                        'blue' => 'info',
                                        'amber' => 'warning',
                                        default => 'gray',
                                    };
                                @endphp
                                <x-filament::badge :color="$badgeColor">
                                    {{ $row['status_rekomendasi'] }}
                                </x-filament::badge>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
