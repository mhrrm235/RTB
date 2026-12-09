<?php

namespace App\Filament\Pages;

use App\Models\Transaksi;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class LaporanPenjualanPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?string $title = 'Laporan Penjualan Ayam Filet';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.laporan-penjualan-page';

    public string $dariTanggal = '';

    public string $sampaiTanggal = '';

    public string $status = '';

    public function mount(): void
    {
        $this->dariTanggal = now()->startOfMonth()->format('Y-m-d');
        $this->sampaiTanggal = now()->format('Y-m-d');
        $this->status = '';
    }

    public function getTransaksisProperty(): Collection
    {
        return Transaksi::with(['user', 'details.produk'])
            ->when($this->dariTanggal, fn ($q) => $q->whereDate('tanggal_transaksi', '>=', $this->dariTanggal))
            ->when($this->sampaiTanggal, fn ($q) => $q->whereDate('tanggal_transaksi', '<=', $this->sampaiTanggal))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('tanggal_transaksi')
            ->get();
    }

    public function getRingkasanProperty(): array
    {
        $items = $this->transaksis;
        $valid = $items->where('status', '!=', Transaksi::STATUS_DIBATALKAN);

        $totalKg = $valid->sum(fn ($trx) => $trx->details->sum('jumlah'));
        $totalPendapatan = $valid->sum('total_bayar');

        return [
            'total_transaksi' => $items->count(),
            'transaksi_valid' => $valid->count(),
            'total_kg' => $totalKg,
            'total_pendapatan' => $totalPendapatan,
        ];
    }
}
