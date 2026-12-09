<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerbandinganKriteria extends Model
{
    protected $fillable = [
        'kriteria_baris_id',
        'kriteria_kolom_id',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'float',
        ];
    }

    public function kriteriaBaris(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_baris_id');
    }

    public function kriteriaKolom(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_kolom_id');
    }
}
