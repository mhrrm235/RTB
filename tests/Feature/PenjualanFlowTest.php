<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_publik_dapat_diakses(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Rudi Tirta Broiler');
        $this->get('/katalog')->assertStatus(200)->assertSee('Filet Dada');
        $this->get('/rekomendasi')->assertStatus(200)->assertSee('0.9841');
        $this->get('/login')->assertStatus(200);
    }

    public function test_checkout_mengurangi_stok_otomatis_dan_pembatalan_mengembalikan_stok(): void
    {
        $pelanggan = User::where('username', 'pelanggan')->first();
        $produk = Produk::where('kode_produk', 'A1')->first();
        $stokAwal = $produk->stok;

        $this->actingAs($pelanggan)
            ->post(route('keranjang.tambah', $produk), ['jumlah' => 5])
            ->assertRedirect();

        $this->actingAs($pelanggan)
            ->post(route('checkout.proses'), [
                'nama_penerima' => $pelanggan->name,
                'nomor_telepon' => '08123456789',
                'alamat_pengiriman' => 'Pamulang',
                'metode_pembayaran' => 'transfer',
            ])
            ->assertRedirect();

        $produk->refresh();
        $this->assertEquals($stokAwal - 5, $produk->stok);

        $trx = Transaksi::latest('id')->first();
        $this->actingAs($pelanggan)
            ->post(route('pesanan.batalkan', $trx))
            ->assertRedirect();

        $produk->refresh();
        $this->assertEquals($stokAwal, $produk->stok);
    }

    public function test_checkout_gagal_jika_stok_tidak_mencukupi(): void
    {
        $pelanggan = User::where('username', 'pelanggan')->first();
        $produk = Produk::where('kode_produk', 'A5')->first(); // stok = 35
        $stokAwal = $produk->stok;

        $this->actingAs($pelanggan)
            ->withSession(['keranjang' => [$produk->id => $stokAwal + 10]])
            ->post(route('checkout.proses'), [
                'nama_penerima' => $pelanggan->name,
                'nomor_telepon' => '08123456789',
                'alamat_pengiriman' => 'Pamulang',
                'metode_pembayaran' => 'transfer',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $produk->refresh();
        $this->assertEquals($stokAwal, $produk->stok);
    }

    public function test_admin_dapat_mengakses_seluruh_halaman_filament_dan_laporan(): void
    {
        $admin = User::where('username', 'admin')->first();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/produks')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kriterias')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/transaksis')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/perhitungan-spk-page')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/laporan-penjualan-page')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/laporan-penjualan/cetak')->assertStatus(200);
    }
}
