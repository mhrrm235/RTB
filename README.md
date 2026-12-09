# Sistem Pendukung Keputusan Penjualan Ayam Filet Berbasis Web (AHP & SAW)

Aplikasi web **Rudi Tirta Broiler (RTB)** yang dibangun menggunakan **Laravel 11**, **Filament v3**, **Tailwind CSS**, dan **MySQL** sesuai rancangan pada dokumen skripsi *"Sistem Pendukung Keputusan Penjualan Ayam Filet Berbasis Web Menggunakan Metode AHP dan SAW"*.

## Fitur Utama
1. **Portal Pelanggan**:
   - Beranda & Top 3 Rekomendasi Ayam Filet (`/`)
   - Katalog Produk Real-Time & Detail Produk (`/katalog`, `/produk/{id}`)
   - Halaman Rekomendasi SPK AHP & SAW (`/rekomendasi`) lengkap dengan bobot kriteria, matriks ternormalisasi (R), dan nilai preferensi (V)
   - Keranjang Belanja & Checkout dengan Validasi & Pengurangan Stok Otomatis (`/keranjang`, `/checkout`)
   - Riwayat Pesanan, Unggah Bukti Bayar, Pembatalan (Stok Kembali Otomatis), & Cetak Nota (`/pesanan`)
2. **Panel Admin Filament (`/admin`)**:
   - Dashboard Ringkasan Penjualan & Peringkat SAW
   - Manajemen Produk Ayam Filet (`A1`–`A7`), Kriteria (`C1`–`C5`), Transaksi Penjualan, dan Pengguna
   - Halaman Interaktif **Perhitungan AHP & SAW** (uji konsistensi CR ≤ 0,1)
   - **Laporan Penjualan** dengan filter tanggal/status & Cetak Laporan (`/admin/laporan-penjualan/cetak`)

## Akun Bawaan (Seeder)
- **Admin RTB**: Username `admin` / Email `admin@ruditirtabroiler.com` | Password: `password`
- **Pelanggan**: Username `pelanggan` / Email `pelanggan@gmail.com` | Password: `password`

## Menjalankan Aplikasi di XAMPP
1. Pastikan **Apache** dan **MySQL** di XAMPP Control Panel aktif.
2. Pastikan ekstensi `extension=intl` aktif di `C:\xampp\php\php.ini` agar tabel Filament dapat memformat angka lokal (`id`).
3. Akses `http://localhost/RudiTirtaBroiler/public` atau jalankan `php -d extension=intl artisan serve`.
