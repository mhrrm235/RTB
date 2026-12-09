<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Transaksi extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_konfirmasi';
    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'user_id',
        'nama_penerima',
        'nomor_telepon',
        'alamat_pengiriman',
        'metode_pembayaran',
        'bukti_pembayaran',
        'total_bayar',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu Konfirmasi',
            self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? $this->status;
    }

    public static function generateKodeTransaksi(): string
    {
        $prefix = 'TRX-RTB-' . now()->format('Ymd') . '-';
        $last = static::where('kode_transaksi', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($last) {
            $lastNum = (int) substr($last->kode_transaksi, strlen($prefix));
            $nextNumber = $lastNum + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Batalkan transaksi dan kembalikan stok produk secara atomik.
     */
    public function batalkanDanKembalikanStok(): bool
    {
        return DB::transaction(function () {
            $trx = static::where('id', $this->id)->lockForUpdate()->first();
            if (! $trx || $trx->status === self::STATUS_DIBATALKAN) {
                return false;
            }

            foreach ($trx->details()->with('produk')->get() as $detail) {
                if ($detail->produk) {
                    $detail->produk->increment('stok', $detail->jumlah);
                }
            }

            $trx->update(['status' => self::STATUS_DIBATALKAN]);

            return true;
        });
    }
}
