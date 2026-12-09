<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan — Rudi Tirta Broiler</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1c1917; max-width: 960px; margin: 24px auto; padding: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 12px; }
        th, td { border: 1px solid #d6d3d1; padding: 7px; text-align: left; }
        th { background: #f5f5f4; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #d97706; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak Laporan
        </button>
    </div>

    <h2 style="margin:0;">LAPORAN PENJUALAN AYAM FILET — RUDI TIRTA BROILER (RTB)</h2>
    <p style="font-size: 13px; color: #57534e; margin-top: 4px;">
        Periode: {{ $dari }} s/d {{ $sampai }} &bull; Total Terjual: <strong>{{ number_format($totalKg, 0, ',', '.') }} kg</strong> &bull; Total Pendapatan: <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Rincian Produk</th>
                <th>Status</th>
                <th class="right">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksis as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->user->name ?? $trx->nama_penerima }}</td>
                    <td>
                        @foreach ($trx->details as $d)
                            {{ $d->produk->nama_produk ?? '-' }} ({{ $d->jumlah }} kg)<br>
                        @endforeach
                    </td>
                    <td>{{ $trx->status_label }}</td>
                    <td class="right">Rp {{ number_format((float) $trx->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
