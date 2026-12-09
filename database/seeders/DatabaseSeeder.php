<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Kriteria;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\SpkAhpSawService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengguna (Admin & Pelanggan)
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Rudi Tirta Broiler',
                'email' => 'admin@ruditirtabroiler.com',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081234567890',
                'alamat' => 'Pemotongan Ayam Rudi Tirta Broiler, Pamulang',
                'peran' => 'admin',
                'tanggal_daftar' => now(),
            ]
        );

        $pelanggan1 = User::updateOrCreate(
            ['username' => 'pelanggan'],
            [
                'name' => 'Budi Santoso (Katering)',
                'email' => 'pelanggan@gmail.com',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081298765432',
                'alamat' => 'Jl. Raya Pamulang No. 45, Tangerang Selatan',
                'peran' => 'pelanggan',
                'tanggal_daftar' => now()->subDays(10),
            ]
        );

        $pelanggan2 = User::updateOrCreate(
            ['username' => 'restoran_nusantara'],
            [
                'name' => 'Restoran Nusantara',
                'email' => 'dapur@nusantara.co.id',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081355551234',
                'alamat' => 'Jl. Siliwangi No. 12, Pamulang',
                'peran' => 'pelanggan',
                'tanggal_daftar' => now()->subDays(5),
            ]
        );

        // 2. Kriteria Penilaian (Tabel 3.3)
        $kriterias = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'atribut_produk' => 'harga', 'satuan' => 'Rupiah / kg', 'jenis' => 'cost', 'urutan' => 1, 'keterangan' => 'Semakin rendah harga jual per kg, semakin baik nilainya.'],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Kualitas', 'atribut_produk' => 'nilai_kualitas', 'satuan' => 'Skala 1 - 5', 'jenis' => 'benefit', 'urutan' => 2, 'keterangan' => 'Tingkat kerapian potongan, bebas tulang/memar, dan mutu daging.'],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'Kesegaran', 'atribut_produk' => 'nilai_kesegaran', 'satuan' => 'Skala 1 - 5', 'jenis' => 'benefit', 'urutan' => 3, 'keterangan' => 'Kesegaran fisik daging (warna cerah, aroma segar, tekstur kenyal).'],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Berat', 'atribut_produk' => 'berat', 'satuan' => 'Gram / kemasan', 'jenis' => 'benefit', 'urutan' => 4, 'keterangan' => 'Bobot standar kemasan produk ayam filet yang tersedia.'],
            ['kode_kriteria' => 'C5', 'nama_kriteria' => 'Ketersediaan Stok', 'atribut_produk' => 'stok', 'satuan' => 'Kilogram (kg)', 'jenis' => 'benefit', 'urutan' => 5, 'keterangan' => 'Jumlah ketersediaan stok harian yang siap dipesan.'],
        ];

        foreach ($kriterias as $k) {
            Kriteria::updateOrCreate(['kode_kriteria' => $k['kode_kriteria']], $k);
        }

        // 3. Matriks Perbandingan Berpasangan AHP (Tabel 3.7) & Hitung Bobot
        $spk = app(SpkAhpSawService::class);
        $spk->hitungDanSimpanAhp(SpkAhpSawService::matriksStandarRtb());

        // 4. Data Alternatif Produk Ayam Filet (Tabel 3.6)
        $produks = [
            ['kode_produk' => 'A1', 'nama_produk' => 'Filet Dada (Breast Fillet)', 'kategori' => 'Potongan Utama', 'harga' => 48000, 'nilai_kualitas' => 5, 'nilai_kesegaran' => 5, 'berat' => 1000, 'stok' => 85, 'gambar' => 'produk/a1-filet-dada.jpg', 'deskripsi' => 'Potongan otot dada ayam tanpa tulang, tekstur lembut, tinggi protein dan rendah lemak.'],
            ['kode_produk' => 'A2', 'nama_produk' => 'Filet Paha Atas (Boneless Thigh)', 'kategori' => 'Potongan Utama', 'harga' => 46000, 'nilai_kualitas' => 5, 'nilai_kesegaran' => 5, 'berat' => 1000, 'stok' => 70, 'gambar' => 'produk/a2-filet-paha-atas.jpg', 'deskripsi' => 'Daging paha atas tanpa tulang, tekstur lembut dengan rasa gurih alami.'],
            ['kode_produk' => 'A3', 'nama_produk' => 'Filet Paha Bawah', 'kategori' => 'Potongan Utama', 'harga' => 44000, 'nilai_kualitas' => 4, 'nilai_kesegaran' => 4, 'berat' => 1000, 'stok' => 55, 'gambar' => 'produk/a3-filet-paha-bawah.jpg', 'deskripsi' => 'Potongan paha bawah tanpa tulang, tekstur padat dan tetap lembut setelah dimasak.'],
            ['kode_produk' => 'A4', 'nama_produk' => 'Filet Paha Utuh', 'kategori' => 'Potongan Utama', 'harga' => 45000, 'nilai_kualitas' => 4, 'nilai_kesegaran' => 5, 'berat' => 1000, 'stok' => 60, 'gambar' => 'produk/a4-filet-paha-utuh.jpg', 'deskripsi' => 'Daging paha utuh tanpa tulang, cocok untuk porsi besar restoran, hotel, dan katering.'],
            ['kode_produk' => 'A5', 'nama_produk' => 'Filet Tenderloin', 'kategori' => 'Premium', 'harga' => 54000, 'nilai_kualitas' => 5, 'nilai_kesegaran' => 5, 'berat' => 500, 'stok' => 35, 'gambar' => 'produk/a5-filet-tenderloin.jpg', 'deskripsi' => 'Bagian daging ayam paling lembut di bawah filet dada dengan serat otot halus.'],
            ['kode_produk' => 'A6', 'nama_produk' => 'Filet Tanpa Kulit (Skinless Fillet)', 'kategori' => 'Skinless', 'harga' => 50000, 'nilai_kualitas' => 5, 'nilai_kesegaran' => 4, 'berat' => 1000, 'stok' => 65, 'gambar' => 'produk/a6-filet-skinless.jpg', 'deskripsi' => 'Filet ayam tanpa kulit sepenuhnya, rendah lemak untuk pola makan sehat.'],
            ['kode_produk' => 'A7', 'nama_produk' => 'Filet Dengan Kulit (Skin-on Fillet)', 'kategori' => 'Skin-on', 'harga' => 43000, 'nilai_kualitas' => 4, 'nilai_kesegaran' => 4, 'berat' => 1000, 'stok' => 75, 'gambar' => 'produk/a7-filet-skin-on.jpg', 'deskripsi' => 'Filet ayam dengan lapisan kulit yang menjaga kelembapan dan cita rasa gurih saat dipanggang.'],
        ];

        $produkModels = [];
        foreach ($produks as $p) {
            $produkModels[$p['kode_produk']] = Produk::updateOrCreate(['kode_produk' => $p['kode_produk']], $p);
        }

        // 5. Contoh Riwayat Transaksi Penjualan (tanpa mengubah stok live A1..A7)
        if (Transaksi::count() === 0) {
            $t1 = Transaksi::create([
                'kode_transaksi' => 'TRX-RTB-' . now()->subDays(2)->format('Ymd') . '-0001',
                'tanggal_transaksi' => now()->subDays(2),
                'user_id' => $pelanggan1->id,
                'nama_penerima' => $pelanggan1->name,
                'nomor_telepon' => $pelanggan1->nomor_telepon,
                'alamat_pengiriman' => $pelanggan1->alamat,
                'metode_pembayaran' => 'transfer',
                'total_bayar' => 480000 + 230000,
                'status' => Transaksi::STATUS_SELESAI,
                'catatan' => 'Pengiriman pagi jam 07.00',
            ]);
            DetailTransaksi::create(['transaksi_id' => $t1->id, 'produk_id' => $produkModels['A1']->id, 'harga_satuan' => 48000, 'jumlah' => 10, 'subtotal' => 480000]);
            DetailTransaksi::create(['transaksi_id' => $t1->id, 'produk_id' => $produkModels['A2']->id, 'harga_satuan' => 46000, 'jumlah' => 5, 'subtotal' => 230000]);

            $t2 = Transaksi::create([
                'kode_transaksi' => 'TRX-RTB-' . now()->subDay()->format('Ymd') . '-0002',
                'tanggal_transaksi' => now()->subDay(),
                'user_id' => $pelanggan2->id,
                'nama_penerima' => $pelanggan2->name,
                'nomor_telepon' => $pelanggan2->nomor_telepon,
                'alamat_pengiriman' => $pelanggan2->alamat,
                'metode_pembayaran' => 'tunai_cod',
                'total_bayar' => 450000,
                'status' => Transaksi::STATUS_DIKONFIRMASI,
                'catatan' => 'Potong standar restoran',
            ]);
            DetailTransaksi::create(['transaksi_id' => $t2->id, 'produk_id' => $produkModels['A4']->id, 'harga_satuan' => 45000, 'jumlah' => 10, 'subtotal' => 450000]);
        }
    }
}
