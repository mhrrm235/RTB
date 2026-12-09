# Panduan Hosting Aplikasi ke Render (`onrender.com`)

Proyek **Rudi Tirta Broiler (SPK Penjualan Ayam Filet AHP & SAW)** sudah disiapkan lengkap untuk langsung di-hosting ke **Render.com** menggunakan `Dockerfile` dan `render.yaml`.

---

## Langkah 1: Upload Project ke GitHub

1. Buat repositori baru di [GitHub](https://github.com/new) (misalnya beri nama `rudi-tirta-broiler`, boleh Public atau Private).
2. Buka terminal di folder proyek `c:\xampp\htdocs\RudiTirtaBroiler`, lalu hubungkan dan *push* ke GitHub (ganti `USERNAME` dengan username GitHub Anda):
   ```bash
   git remote add origin https://github.com/USERNAME/rudi-tirta-broiler.git
   git push -u origin main
   ```

---

## Langkah 2: Deploy Otomatis di Render (1-Klik Blueprint)

1. Buka [dashboard.render.com](https://dashboard.render.com) dan login (disarankan login menggunakan akun GitHub Anda).
2. Klik tombol **New +** di pojok kanan atas &rarr; pilih **Blueprint**.
3. Pilih repositori `rudi-tirta-broiler` yang baru saja Anda upload.
4. Klik **Apply**. Render akan otomatis membaca file `render.yaml`, membangun Docker image (PHP 8.2 + ekstensi `intl` + Tailwind CSS), menjalankan migrasi database, mengisi data awal produk `A1`–`A7` & bobot AHP-SAW, serta menyalakan website Anda.
5. Tunggu proses *build* selesai (sekitar 3–5 menit), lalu klik link `https://rudi-tirta-broiler-xxxx.onrender.com` di bagian atas halaman!

---

## Akun Login Setelah Live

- **Panel Admin (`/admin`)**:
  - Email: `admin@ruditirtabroiler.com`
  - Password: `password`
- **Pelanggan (`/login`)**:
  - Username: `pelanggan` (atau Email: `pelanggan@gmail.com`)
  - Password: `password`

---

## Catatan Tambahan (Opsional)

- Secara bawaan, `render.yaml` menggunakan **SQLite** agar langsung jalan 100% gratis tanpa batas kuota database dan tanpa kartu kredit. Setiap kali server Render bangun dari mode tidur, data produk `A1`–`A7`, kriteria `C1`–`C5`, dan bobot AHP-SAW otomatis terisi kembali.
- Jika Anda ingin menggunakan **Database Permanen Eksternal** (misalnya PostgreSQL dari Neon/Render atau MySQL dari Aiven/TiDB), cukup ubah **Environment Variables** di Dashboard Render pada menu **Environment** sesuai kredensial database Anda (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
