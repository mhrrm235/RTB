<?php

namespace App\Filament\Widgets;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Services\SpkAhpSawService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $pendapatan = Transaksi::whereIn('status', [
            Transaksi::STATUS_DIKONFIRMASI,
            Transaksi::STATUS_SELESAI,
        ])->sum('total_bayar');

        $menunggu = Transaksi::where('status', Transaksi::STATUS_MENUNGGU)->count();
        $totalStok = Produk::where('aktif', true)->sum('stok');

        $saw = app(SpkAhpSawService::class)->hitungSaw();
        $top = $saw['rankings']->first();

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format((float) $pendapatan, 0, ',', '.'))
                ->description('Transaksi dikonfirmasi & selesai')
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart([35, 50, 42, 68, 75, 90, 100])
                ->color('success'),
            Stat::make('Menunggu Konfirmasi', $menunggu . ' Pesanan')
                ->description('Perlu verifikasi admin')
                ->descriptionIcon('heroicon-m-clock')
                ->color($menunggu > 0 ? 'warning' : 'gray'),
            Stat::make('Total Stok Tersedia', number_format((int) $totalStok, 0, ',', '.') . ' kg')
                ->description(Produk::where('aktif', true)->count() . ' varian ayam filet aktif')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),
            Stat::make('Rekomendasi #1 (SAW)', $top ? $top['produk']->kode_produk . ' - ' . $top['produk']->nama_produk : '-')
                ->description($top ? 'Skor Preferensi V = ' . number_format($top['nilai_v'], 4) : 'Belum dihitung')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('primary'),
        ];
    }
}
