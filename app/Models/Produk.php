<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'nilai_kualitas',
        'nilai_kesegaran',
        'berat',
        'stok',
        'gambar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'nilai_kualitas' => 'integer',
            'nilai_kesegaran' => 'integer',
            'berat' => 'integer',
            'stok' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/produk/default-filet.svg');
        }

        if (str_starts_with($this->gambar, 'http') || str_starts_with($this->gambar, '/')) {
            return $this->gambar;
        }

        if (file_exists(public_path('storage/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }

        if (file_exists(public_path('images/' . $this->gambar))) {
            return asset('images/' . $this->gambar);
        }

        if (file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }

        return asset('images/produk/default-filet.svg');
    }

    public static function labelKualitas(int $skor): string
    {
        return match ($skor) {
            5 => '5 - Sangat Baik (100% bebas tulang & memar)',
            4 => '4 - Baik (potongan rapi, bersih, serat utuh)',
            3 => '3 - Cukup (potongan standar, sedikit lemak)',
            2 => '2 - Kurang (tidak seragam, agak lunak)',
            default => '1 - Sangat Kurang (banyak cacat)',
        };
    }

    public static function labelKesegaran(int $skor): string
    {
        return match ($skor) {
            5 => '5 - Sangat Segar (potong hari ini, merah muda cerah)',
            4 => '4 - Segar (simpan chiller < 12 jam, tanpa bau)',
            3 => '3 - Cukup Segar (simpan chiller 12-24 jam)',
            2 => '2 - Kurang Segar (simpan chiller > 24 jam)',
            default => '1 - Tidak Segar (mendekati batas simpan)',
        };
    }
}
