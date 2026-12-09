<?php

namespace Tests\Unit;

use App\Services\SpkAhpSawService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpkAhpSawServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_perhitungan_ahp_sesuai_tabel_skripsi_dan_konsisten(): void
    {
        $service = new SpkAhpSawService();
        $result = $service->hitungAhp(SpkAhpSawService::matriksStandarRtb());

        $this->assertTrue($result['isConsistent']);
        $this->assertLessThanOrEqual(0.1, $result['cr']);
        $this->assertEqualsWithDelta(5.0281, $result['lambdaMax'], 0.002);
        $this->assertEqualsWithDelta(0.0063, $result['cr'], 0.002);

        // Bobot prioritas Tabel 3.8: [0.1528, 0.2618, 0.4436, 0.0526, 0.0892]
        $this->assertEqualsWithDelta(0.1528, $result['weights'][0], 0.001);
        $this->assertEqualsWithDelta(0.2618, $result['weights'][1], 0.001);
        $this->assertEqualsWithDelta(0.4436, $result['weights'][2], 0.001);
        $this->assertEqualsWithDelta(0.0526, $result['weights'][3], 0.001);
        $this->assertEqualsWithDelta(0.0892, $result['weights'][4], 0.001);
    }

    public function test_matriks_ahp_tidak_konsisten_ditolak(): void
    {
        $this->seed(DatabaseSeeder::class);
        $service = new SpkAhpSawService();

        // Matriks sengaja dibuat tidak konsisten (C1 >> C2, C2 >> C3, tapi C3 >> C1)
        $inconsistent = [
            [1, 9, 1 / 9, 1, 1],
            [1 / 9, 1, 9, 1, 1],
            [9, 1 / 9, 1, 1, 1],
            [1, 1, 1, 1, 1],
            [1, 1, 1, 1, 1],
        ];

        $result = $service->hitungDanSimpanAhp($inconsistent);
        $this->assertFalse($result['isConsistent']);
        $this->assertFalse($result['saved']);
        $this->assertGreaterThan(0.1, $result['cr']);
    }

    public function test_pemeringkatan_saw_sesuai_tabel_3_12(): void
    {
        $this->seed(DatabaseSeeder::class);
        $service = new SpkAhpSawService();

        $saw = $service->hitungSaw();
        $rankings = $saw['rankings'];

        $this->assertCount(7, $rankings);
        $this->assertEquals('A1', $rankings[0]['produk']->kode_produk);
        $this->assertEqualsWithDelta(0.9841, $rankings[0]['nilai_v'], 0.001);
        $this->assertEquals('Sangat Direkomendasikan (Utama)', $rankings[0]['status_rekomendasi']);

        $this->assertEquals('A2', $rankings[1]['produk']->kode_produk);
        $this->assertEqualsWithDelta(0.9743, $rankings[1]['nilai_v'], 0.001);

        $this->assertEquals('A4', $rankings[2]['produk']->kode_produk);
        $this->assertEqualsWithDelta(0.9146, $rankings[2]['nilai_v'], 0.001);

        $this->assertEquals('A3', $rankings[6]['produk']->kode_produk);
        $this->assertEqualsWithDelta(0.8240, $rankings[6]['nilai_v'], 0.001);
    }
}
