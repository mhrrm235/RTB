<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1c1917; max-width: 720px; margin: 24px auto; padding: 16px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #d97706; padding-bottom: 12px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 13px; }
        th, td { border-bottom: 1px solid #e7e5e4; padding: 8px; text-align: left; }
        th { background: #fafaf9; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #d97706; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak Nota
        </button>
    </div>

    <div class="header">
        <div>
            <h2 style="margin:0;">RUDI TIRTA BROILER (RTB)</h2>
            <div style="font-size: 12px; color: #57534e;">Pemotongan &amp; Penjualan Ayam Filet Segar</div>
        </div>
        <div style="text-align: right; font-size: 13px;">
            <div><strong>{{ $transaksi->kode_transaksi }}</strong></div>
            <div>{{ $transaksi->tanggal_transaksi->format('d M Y H:i') }}</div>
            <div>Status: <strong>{{ $transaksi->status_label }}</strong></div>
        </div>
    </div>

    <div style="font-size: 13px; line-height: 1.5;">
        <div><strong>Pelanggan:</strong> {{ $transaksi->nama_penerima }} ({{ $transaksi->nomor_telepon }})</div>
        <div><strong>Alamat:</strong> {{ $transaksi->alamat_pengiriman }}</div>
        <div><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran === 'transfer' ? 'Transfer Bank' : 'Tunai / COD' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk Ayam Filet</th>
                <th class="right">Harga/kg</th>
                <th class="right">Jumlah</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->details as $d)
                <tr>
                    <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                    <td class="right">Rp {{ number_format((float) $d->harga_satuan, 0, ',', '.') }}</td>
                    <td class="right">{{ $d->jumlah }} kg</td>
                    <td class="right">Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="right">Total Bayar</th>
                <th class="right" style="color: #d97706; font-size: 15px;">Rp {{ number_format((float) $transaksi->total_bayar, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
