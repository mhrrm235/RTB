<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'atribut_produk',
        'satuan',
        'jenis',
        'bobot',
        'keterangan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'decimal:6',
            'urutan' => 'integer',
        ];
    }
}
