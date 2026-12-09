<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <x-filament::section>
            <x-slot name="heading">Filter Laporan Penjualan</x-slot>
            <div class="rtb-grid-4" style="align-items: end;">
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.35rem;">Dari Tanggal</label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="dariTanggal" />
                    </x-filament::input.wrapper>
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.35rem;">Sampai Tanggal</label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="sampaiTanggal" />
                    </x-filament::input.wrapper>
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.35rem;">Status Pesanan</label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="status">
                            <option value="">Semua Status</option>
                            @foreach (\App\Models\Transaksi::statusOptions() as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
                <div>
                    <x-filament::button
                        tag="a"
                        :href="route('admin.laporan.cetak', ['dari' => $dariTanggal, 'sampai' => $sampaiTanggal, 'status' => $status])"
                        target="_blank"
                        color="primary"
                        icon="heroicon-o-printer"
                        style="width: 100%;"
                    >
                        Cetak Laporan (Print / PDF)
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        @php $ringkasan = $this->ringkasan; @endphp
        <div class="rtb-grid-4">
            <div class="rtb-kpi-card">
                <div class="rtb-kpi-label">Total Transaksi</div>
                <div class="rtb-kpi-value">{{ $ringkasan['total_transaksi'] }}</div>
            </div>
            <div class="rtb-kpi-card">
                <div class="rtb-kpi-label">Transaksi Valid (Non-Batal)</div>
                <div class="rtb-kpi-value">{{ $ringkasan['transaksi_valid'] }}</div>
            </div>
            <div class="rtb-kpi-card">
                <div class="rtb-kpi-label">Total Ayam Filet Terjual</div>
                <div class="rtb-kpi-value">{{ number_format($ringkasan['total_kg'], 0, ',', '.') }} kg</div>
            </div>
            <div class="rtb-kpi-card">
                <div class="rtb-kpi-label">Total Pendapatan</div>
                <div class="rtb-kpi-value" style="color: #d97706;">
                    Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}
                </div>
            </div>
        </div>

        <x-filament::section>
            <x-slot name="heading">Rekapitulasi Transaksi Penjualan</x-slot>
            <div class="rtb-table-wrap">
                <table class="rtb-table">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Item Produk</th>
                            <th>Status</th>
                            <th style="text-align: right;">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->transaksis as $trx)
                            <tr>
                                <td style="font-weight: 700;">{{ $trx->kode_transaksi }}</td>
                                <td>{{ $trx->tanggal_transaksi->format('d M Y H:i') }}</td>
                                <td>{{ $trx->user->name ?? $trx->nama_penerima }}</td>
                                <td style="font-size: 0.8rem;">
                                    @foreach ($trx->details as $d)
                                        <div>{{ $d->produk->nama_produk ?? '-' }} ({{ $d->jumlah }} kg)</div>
                                    @endforeach
                                </td>
                                <td>
                                    @php
                                        $statusColor = match ($trx->status) {
                                            \App\Models\Transaksi::STATUS_MENUNGGU => 'warning',
                                            \App\Models\Transaksi::STATUS_DIKONFIRMASI => 'info',
                                            \App\Models\Transaksi::STATUS_SELESAI => 'success',
                                            \App\Models\Transaksi::STATUS_DIBATALKAN => 'danger',
                                            default => 'gray',
                                        };
                                    @endphp
                                    <x-filament::badge :color="$statusColor">
                                        {{ $trx->status_label }}
                                    </x-filament::badge>
                                </td>
                                <td style="text-align: right; font-weight: 700;">
                                    Rp {{ number_format((float) $trx->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 2rem; text-align: center; color: #6b7280;">
                                    Tidak ada data transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
