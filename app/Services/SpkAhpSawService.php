<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\PerbandinganKriteria;
use App\Models\Produk;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SpkAhpSawService
{
    /**
     * Daftar Nilai Random Index (RI) Saaty (Tabel 3.10).
     */
    public const RANDOM_INDEX = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * Matriks perbandingan berpasangan standar RTB sesuai Tabel 3.7.
     * Index 0..4 => C1 (Harga), C2 (Kualitas), C3 (Kesegaran), C4 (Berat), C5 (Stok).
     */
    public static function matriksStandarRtb(): array
    {
        return [
            [1.0,     0.5,     1 / 3,   3.0, 2.0],
            [2.0,     1.0,     0.5,     5.0, 3.0],
            [3.0,     2.0,     1.0,     7.0, 5.0],
            [1 / 3,   1 / 5,   1 / 7,   1.0, 0.5],
            [0.5,     1 / 3,   1 / 5,   2.0, 1.0],
        ];
    }

    /**
     * Hitung AHP dari matriks persegi n x n tanpa menyimpan ke database.
     */
    public function hitungAhp(array $matrix): array
    {
        $n = count($matrix);
        if ($n === 0) {
            return [
                'n' => 0,
                'matrixA' => [],
                'columnSums' => [],
                'normalizedMatrix' => [],
                'rowSums' => [],
                'weights' => [],
                'vectorAw' => [],
                'consistencyVector' => [],
                'lambdaMax' => 0.0,
                'ci' => 0.0,
                'ri' => 0.0,
                'cr' => 0.0,
                'isConsistent' => false,
            ];
        }

        // Pastikan diagonal = 1 dan elemen simetris resiprokal
        $matrixA = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $matrixA[$i][$j] = 1.0;
                } elseif ($i < $j) {
                    $val = (float) ($matrix[$i][$j] ?? 1.0);
                    $matrixA[$i][$j] = $val > 0 ? $val : 1.0;
                } else {
                    $upper = (float) ($matrixA[$j][$i] ?? 1.0);
                    $matrixA[$i][$j] = $upper > 0 ? (1.0 / $upper) : 1.0;
                }
            }
        }

        // Langkah 1: Jumlah setiap kolom
        $columnSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += $matrixA[$i][$j];
            }
        }

        // Langkah 2: Normalisasi matriks dan hitung bobot prioritas (W)
        $normalizedMatrix = [];
        $rowSums = array_fill(0, $n, 0.0);
        $weights = array_fill(0, $n, 0.0);

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalizedMatrix[$i][$j] = $columnSums[$j] > 0
                    ? $matrixA[$i][$j] / $columnSums[$j]
                    : 0.0;
                $rowSums[$i] += $normalizedMatrix[$i][$j];
            }
            $weights[$i] = $rowSums[$i] / $n;
        }

        // Langkah 3: Uji Konsistensi (A x W, lambda_max, CI, CR)
        $vectorAw = array_fill(0, $n, 0.0);
        $consistencyVector = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $vectorAw[$i] += $matrixA[$i][$j] * $weights[$j];
            }
            $consistencyVector[$i] = $weights[$i] > 0 ? ($vectorAw[$i] / $weights[$i]) : 0.0;
        }

        $lambdaMax = array_sum($consistencyVector) / $n;
        $ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0.0;
        $ri = self::RANDOM_INDEX[$n] ?? 1.49;
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;
        $isConsistent = $cr <= 0.1;

        return [
            'n' => $n,
            'matrixA' => $matrixA,
            'columnSums' => $columnSums,
            'normalizedMatrix' => $normalizedMatrix,
            'rowSums' => $rowSums,
            'weights' => $weights,
            'vectorAw' => $vectorAw,
            'consistencyVector' => $consistencyVector,
            'lambdaMax' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'isConsistent' => $isConsistent,
        ];
    }

    /**
     * Hitung AHP dan simpan bobot ke tabel kriterias + perbandingan_kriterias jika CR <= 0.1.
     */
    public function hitungDanSimpanAhp(array $matrix): array
    {
        $kriterias = Kriteria::orderBy('urutan')->get();
        $result = $this->hitungAhp($matrix);

        if (! $result['isConsistent']) {
            return array_merge($result, [
                'saved' => false,
                'message' => 'Matriks tidak konsisten (CR = ' . number_format($result['cr'], 4) . ' > 0,1), mohon perbaiki nilai perbandingan.',
            ]);
        }

        DB::transaction(function () use ($kriterias, $result) {
            foreach ($kriterias as $i => $kriteria) {
                $kriteria->update([
                    'bobot' => round($result['weights'][$i], 6),
                ]);

                foreach ($kriterias as $j => $kriteriaKolom) {
                    PerbandinganKriteria::updateOrCreate(
                        [
                            'kriteria_baris_id' => $kriteria->id,
                            'kriteria_kolom_id' => $kriteriaKolom->id,
                        ],
                        [
                            'nilai' => $result['matrixA'][$i][$j],
                        ]
                    );
                }
            }
        });

        return array_merge($result, [
            'saved' => true,
            'message' => 'Matriks konsisten (CR = ' . number_format($result['cr'], 4) . ' <= 0,1). Bobot prioritas berhasil disimpan.',
        ]);
    }

    /**
     * Ambil matriks perbandingan berpasangan tersimpan dari database (atau matriks standar RTB).
     */
    public function ambilMatriksTersimpan(): array
    {
        $kriterias = Kriteria::orderBy('urutan')->get();
        $n = $kriterias->count();
        if ($n === 0) {
            return [];
        }

        $pairs = PerbandinganKriteria::all()->keyBy(function ($item) {
            return $item->kriteria_baris_id . '_' . $item->kriteria_kolom_id;
        });

        if ($pairs->isEmpty()) {
            return self::matriksStandarRtb();
        }

        $matrix = [];
        foreach ($kriterias as $i => $row) {
            foreach ($kriterias as $j => $col) {
                $key = $row->id . '_' . $col->id;
                $matrix[$i][$j] = $pairs->has($key) ? (float) $pairs[$key]->nilai : ($i === $j ? 1.0 : 1.0);
            }
        }

        return $matrix;
    }

    /**
     * Hitung pemeringkatan produk ayam filet menggunakan metode SAW (Pseudocode 3.1).
     */
    public function hitungSaw(?Collection $produks = null, ?array $customWeights = null): array
    {
        $kriterias = Kriteria::orderBy('urutan')->get();
        $produks = $produks ?? Produk::where('aktif', true)->where('stok', '>', 0)->orderBy('kode_produk')->get();

        if ($kriterias->isEmpty() || $produks->isEmpty()) {
            return [
                'kriterias' => $kriterias,
                'produks' => $produks,
                'weights' => [],
                'matrixX' => [],
                'acuan' => [],
                'matrixR' => [],
                'rankings' => collect(),
            ];
        }

        // Gunakan bobot custom jika diberikan, atau bobot AHP dari database
        $weights = [];
        foreach ($kriterias as $idx => $kriteria) {
            $weights[$idx] = $customWeights[$idx] ?? (float) $kriteria->bobot;
        }
        $totalWeight = array_sum($weights);
        if ($totalWeight <= 0) {
            $weights = array_fill(0, $kriterias->count(), 1 / $kriterias->count());
        }

        // Bangun Matriks Keputusan X[m][n]
        $matrixX = [];
        foreach ($produks as $i => $produk) {
            foreach ($kriterias as $j => $kriteria) {
                $attr = $kriteria->atribut_produk;
                $matrixX[$i][$j] = (float) ($produk->{$attr} ?? 0);
            }
        }

        // Langkah 1 SAW: Nilai acuan (Min untuk Cost, Max untuk Benefit) & Matriks Ternormalisasi R[m][n]
        $acuan = [];
        $matrixR = [];
        $m = $produks->count();
        $n = $kriterias->count();

        for ($j = 0; $j < $n; $j++) {
            $colValues = [];
            for ($i = 0; $i < $m; $i++) {
                $colValues[] = $matrixX[$i][$j];
            }

            if ($kriterias[$j]->jenis === 'cost') {
                $positiveValues = array_filter($colValues, fn ($v) => $v > 0);
                $nilaiAcuan = ! empty($positiveValues) ? min($positiveValues) : 0.0;
                $acuan[$j] = $nilaiAcuan;

                for ($i = 0; $i < $m; $i++) {
                    $matrixR[$i][$j] = ($matrixX[$i][$j] > 0 && $nilaiAcuan > 0)
                        ? ($nilaiAcuan / $matrixX[$i][$j])
                        : 0.0;
                }
            } else {
                $nilaiAcuan = ! empty($colValues) ? max($colValues) : 0.0;
                $acuan[$j] = $nilaiAcuan;

                for ($i = 0; $i < $m; $i++) {
                    $matrixR[$i][$j] = $nilaiAcuan > 0
                        ? ($matrixX[$i][$j] / $nilaiAcuan)
                        : 0.0;
                }
            }
        }

        // Langkah 2 SAW: Nilai Preferensi V_i = sum(W_j * R_ij)
        $results = [];
        foreach ($produks as $i => $produk) {
            $nilaiV = 0.0;
            $rRow = [];
            $xRow = [];
            for ($j = 0; $j < $n; $j++) {
                $nilaiV += $weights[$j] * $matrixR[$i][$j];
                $rRow[$kriterias[$j]->kode_kriteria] = $matrixR[$i][$j];
                $xRow[$kriterias[$j]->kode_kriteria] = $matrixX[$i][$j];
            }

            $results[] = [
                'produk' => $produk,
                'x' => $xRow,
                'r' => $rRow,
                'nilai_v' => $nilaiV,
            ];
        }

        // Urutkan menurun berdasarkan nilai preferensi V
        usort($results, fn ($a, $b) => $b['nilai_v'] <=> $a['nilai_v']);

        // Tetapkan peringkat & status rekomendasi sesuai Tabel 3.12
        $rankings = collect($results)->values()->map(function ($item, $index) {
            $peringkat = $index + 1;
            $v = $item['nilai_v'];

            if ($peringkat === 1) {
                $status = 'Sangat Direkomendasikan (Utama)';
                $badgeColor = 'emerald';
            } elseif ($v >= 0.95) {
                $status = 'Sangat Direkomendasikan';
                $badgeColor = 'green';
            } elseif ($v >= 0.88) {
                $status = 'Direkomendasikan';
                $badgeColor = 'blue';
            } elseif ($v >= 0.86) {
                $status = 'Cukup Direkomendasikan';
                $badgeColor = 'amber';
            } else {
                $status = 'Alternatif Pendukung';
                $badgeColor = 'slate';
            }

            return array_merge($item, [
                'peringkat' => $peringkat,
                'status_rekomendasi' => $status,
                'badge_color' => $badgeColor,
            ]);
        });

        return [
            'kriterias' => $kriterias,
            'produks' => $produks,
            'weights' => $weights,
            'matrixX' => $matrixX,
            'acuan' => $acuan,
            'matrixR' => $matrixR,
            'rankings' => $rankings,
        ];
    }
}
