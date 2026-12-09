# Penjelasan Rumus Perhitungan Rekomendasi Ayam Filet (Metode AHP & SAW)

Dokumen ini menjelaskan cara kerja perhitungan rekomendasi produk ayam filet di **Rudi Tirta Broiler (RTB)** dengan bahasa yang sederhana dan mudah dipahami.

---

## 1. Inti Ceritanya: Kenapa Pakai Dua Metode (AHP dan SAW)?

Bayangkan Anda sedang memilih ayam filet untuk dimasak atau dijual kembali. Biasanya Anda mempertimbangkan beberapa hal sekaligus: kesegarannya, kualitas potongannya, harganya, berat kemasannya, dan apakah stoknya banyak.

Agar rekomendasi tidak berdasarkan tebakan atau perasaan saja, digunakanlah dua metode yang saling melengkapi:

1. **Metode Pertama: AHP (Menentukan Seberapa Penting Setiap Kriteria)**
   AHP bertugas menjawab pertanyaan: *"Dari lima hal tadi, mana yang paling penting dan berapa persen bobotnya?"*
   Misalnya, karena ayam filet adalah bahan makanan segar, **Kesegaran** tentu jauh lebih penting daripada sekadar **Berat Kemasan**. AHP menghitung persentase bobot yang adil untuk masing-masing kriteria, sekaligus mengecek apakah penilaian kita masuk akal (tidak plin-plan).

2. **Metode Kedua: SAW (Memberi Nilai Rapor dan Mengurutkan Produk)**
   Setelah bobot tiap kriteria diketahui, SAW bertugas menilai ketujuh jenis ayam filet satu per satu—mirip seperti menghitung nilai rapor sekolah—lalu mengurutkannya dari peringkat 1 sampai peringkat 7.

---

## 2. Lima Hal yang Dinilai (Kriteria)

Ada 5 kriteria yang menjadi dasar penilaian produk ayam filet di Rudi Tirta Broiler:

1. **Harga (Rp/kg)** — Sifatnya **Makin Murah Makin Bagus** (*Cost*).
2. **Kualitas (Skala 1 – 5)** — Sifatnya **Makin Tinggi Makin Bagus** (*Benefit*). Nilai 5 berarti potongan sangat rapi, bersih, dan 100% bebas tulang maupun memar.
3. **Kesegaran (Skala 1 – 5)** — Sifatnya **Makin Tinggi Makin Bagus** (*Benefit*). Nilai 5 berarti ayam dipotong hari ini, warnanya merah muda cerah, dan teksturnya kenyal.
4. **Berat Kemasan (gram)** — Sifatnya **Makin Tinggi Makin Bagus** (*Benefit*).
5. **Ketersediaan Stok (kg)** — Sifatnya **Makin Tinggi Makin Bagus** (*Benefit*). Stok yang banyak menjamin pesanan pelanggan bisa langsung dipenuhi.

---

## 3. Data 7 Produk Ayam Filet yang Dinilai

Berikut adalah data nyata 7 produk ayam filet yang tersedia di Rudi Tirta Broiler:

| Kode | Nama Produk Ayam Filet | Harga (Rp/kg) | Kualitas | Kesegaran | Berat (gr) | Stok (kg) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **A1** | Filet Dada (Breast Fillet) | 48.000 | 5 | 5 | 1000 | 85 |
| **A2** | Filet Paha Atas (Boneless Thigh) | 46.000 | 5 | 5 | 1000 | 70 |
| **A3** | Filet Paha Bawah | 44.000 | 4 | 4 | 1000 | 55 |
| **A4** | Filet Paha Utuh | 45.000 | 4 | 5 | 1000 | 60 |
| **A5** | Filet Tenderloin | 54.000 | 5 | 5 | 500 | 35 |
| **A6** | Filet Tanpa Kulit (Skinless Fillet) | 50.000 | 5 | 4 | 1000 | 65 |
| **A7** | Filet Dengan Kulit (Skin-on Fillet) | 43.000 | 4 | 4 | 1000 | 75 |

Dari tabel di atas, kita bisa melihat patokan terbaik di setiap kolom:
- **Harga paling murah**: Rp 43.000 (Filet Dengan Kulit)
- **Kualitas paling tinggi**: 5
- **Kesegaran paling tinggi**: 5
- **Berat paling tinggi**: 1000 gram
- **Stok paling banyak**: 85 kg (Filet Dada)

---

## 4. Tahap Pertama (AHP): Menentukan Bobot Pentingnya Tiap Kriteria

### Langkah 1: Membandingkan Kriteria Satu Lawan Satu
Pengelola usaha membandingkan tingkat kepentingan antar kriteria menggunakan angka **1 sampai 9**:
- **1** = Sama penting
- **3** = Sedikit lebih penting
- **5** = Lebih penting
- **7** = Sangat lebih penting
- **9** = Mutlak lebih penting

Contohnya:
- Jika **Kesegaran** dinilai **3 kali lebih penting** daripada **Harga**, maka kebalikannya **Harga** bernilai **1/3 (0,3333)** dibanding **Kesegaran**.
- Jika kriteria dibandingkan dengan dirinya sendiri (misal Harga vs Harga), nilainya pasti **1**.

Setelah semua perbandingan diisi, masing-masing kolom dijumlahkan ke bawah:

| Kriteria | Harga | Kualitas | Kesegaran | Berat | Stok |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Harga** | 1,0000 | 0,5000 | 0,3333 | 3,0000 | 2,0000 |
| **Kualitas** | 2,0000 | 1,0000 | 0,5000 | 5,0000 | 3,0000 |
| **Kesegaran** | 3,0000 | 2,0000 | 1,0000 | 7,0000 | 5,0000 |
| **Berat** | 0,3333 | 0,2000 | 0,1429 | 1,0000 | 0,5000 |
| **Stok** | 0,5000 | 0,3333 | 0,2000 | 2,0000 | 1,0000 |
| **Total Kolom** | **6,8333** | **4,0333** | **2,1762** | **18,0000** | **11,5000** |

---

### Langkah 2: Menghitung Persentase Bobot Prioritas

Cara menghitungnya sangat sederhana:
1. **Bagi setiap angka dengan Total Kolomnya** (agar skalanya seimbang).
2. **Rata-ratakan ke samping (per baris)** untuk mendapatkan bobot masing-masing kriteria.

**Rumus sederhananya:**
- `Angka Baru = Angka Lama ÷ Total Kolom`
- `Bobot Kriteria = Rata-rata dari 5 angka baru pada baris tersebut`

Contoh untuk baris **Harga**:
- `1,0000 ÷ 6,8333 = 0,1463`
- `0,5000 ÷ 4,0333 = 0,1240`
- `0,3333 ÷ 2,1762 = 0,1532`
- `3,0000 ÷ 18,0000 = 0,1667`
- `2,0000 ÷ 11,5000 = 0,1739`
- Rata-ratanya: `(0,1463 + 0,1240 + 0,1532 + 0,1667 + 0,1739) ÷ 5 = 0,1528` (atau **15,28%**)

Jika cara yang sama dilakukan untuk kelima kriteria, hasil bobotnya adalah:
1. **Kesegaran**: **0,4436** (**44,36%**) — *Paling menentukan*
2. **Kualitas**: **0,2618** (**26,18%**)
3. **Harga**: **0,1528** (**15,28%**)
4. **Ketersediaan Stok**: **0,0892** (**8,92%**)
5. **Berat Kemasan**: **0,0526** (**5,26%**)
- **Total seluruh bobot**: **1,0000** (**100%**)

---

### Langkah 3: Mengecek Apakah Penilaian Kita Konsisten (Tidak Plin-Plan)

Dalam AHP, kita harus mengecek apakah perbandingan kita masuk akal. Contoh tidak masuk akal: *"Saya bilang Kesegaran lebih penting dari Kualitas, Kualitas lebih penting dari Harga, tapi saya malah bilang Harga lebih penting dari Kesegaran."*

Untuk mengeceknya, dihitung **Rasio Konsistensi (CR)** dengan aturan:
- Jika **CR kurang dari atau sama dengan 0,1 (10%)**, maka penilaian **KONSISTEN** dan boleh dipakai.
- Jika **CR lebih dari 0,1 (10%)**, penilaian dianggap **TIDAK KONSISTEN** dan harus diperbaiki.

Dari matriks di atas, hasil perhitungannya:
1. Nilai rata-rata eigen maksimum yang didapat = **5,0281**
2. Indeks Konsistensi (CI) = `(5,0281 - 5) ÷ (5 - 1) = 0,0070`
3. Karena ada 5 kriteria, angka pembanding standar Saaty (RI) adalah **1,12**.
4. Rasio Konsistensi (CR) = `0,0070 ÷ 1,12 = 0,0063` (hanya **0,63%**).

Karena **0,0063 jauh lebih kecil dari 0,1**, maka bobot kriteria dinyatakan **KONSISTEN** dan sah digunakan ke tahap berikutnya.

---

## 5. Tahap Kedua (SAW): Menghitung Peringkat Ayam Filet Terbaik

### Langkah 1: Menyamakan Skala Nilai (Normalisasi 0 sampai 1)

Kita tidak bisa langsung menjumlahkan harga Rp 48.000 dengan kualitas bernilai 5, karena satuannya berbeda jauh. Oleh karena itu, semua angka diubah dulu menjadi skala **0 sampai 1** dengan dua aturan:

1. **Untuk Harga (Makin Murah Makin Bagus):**
   `Nilai Normalisasi = Harga Paling Murah ÷ Harga Produk Ini`
   - Contoh **Filet Dada (Rp 48.000)**: `43.000 ÷ 48.000 = 0,8958`
   - Contoh **Filet Dengan Kulit (Rp 43.000)**: `43.000 ÷ 43.000 = 1,0000` (nilai sempurna karena paling murah)

2. **Untuk Kualitas, Kesegaran, Berat, dan Stok (Makin Tinggi Makin Bagus):**
   `Nilai Normalisasi = Nilai Produk Ini ÷ Nilai Paling Tinggi`
   - Contoh **Stok Filet Dada (85 kg)**: `85 ÷ 85 = 1,0000` (nilai sempurna karena stok terbanyak)
   - Contoh **Stok Filet Paha Atas (70 kg)**: `70 ÷ 85 = 0,8235`
   - Contoh **Berat Filet Tenderloin (500 gr)**: `500 ÷ 1000 = 0,5000`

Hasil penyamaan skala untuk seluruh 7 produk adalah sebagai berikut:

| Kode | Nama Produk | Nilai Harga | Nilai Kualitas | Nilai Kesegaran | Nilai Berat | Nilai Stok |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **A1** | Filet Dada | 0,8958 | 1,0000 | 1,0000 | 1,0000 | 1,0000 |
| **A2** | Filet Paha Atas | 0,9348 | 1,0000 | 1,0000 | 1,0000 | 0,8235 |
| **A3** | Filet Paha Bawah | 0,9773 | 0,8000 | 0,8000 | 1,0000 | 0,6471 |
| **A4** | Filet Paha Utuh | 0,9556 | 0,8000 | 1,0000 | 1,0000 | 0,7059 |
| **A5** | Filet Tenderloin | 0,7963 | 1,0000 | 1,0000 | 0,5000 | 0,4118 |
| **A6** | Filet Tanpa Kulit | 0,8600 | 1,0000 | 0,8000 | 1,0000 | 0,7647 |
| **A7** | Filet Dengan Kulit | 1,0000 | 0,8000 | 0,8000 | 1,0000 | 0,8824 |

---

### Langkah 2: Mengalikan dengan Bobot & Menjumlahkan Skor Akhir

Sekarang kita hitung nilai akhir setiap produk—persis seperti menghitung nilai rapor akhir:
`Skor Akhir = (Bobot Harga × Nilai Harga) + (Bobot Kualitas × Nilai Kualitas) + (Bobot Kesegaran × Nilai Kesegaran) + (Bobot Berat × Nilai Berat) + (Bobot Stok × Nilai Stok)`

Rincian perhitungannya untuk ketujuh produk:

1. **Filet Dada (A1)**:
   `(0,1528 × 0,8958) + (0,2618 × 1,0000) + (0,4436 × 1,0000) + (0,0526 × 1,0000) + (0,0892 × 1,0000) = 0,9841`
2. **Filet Paha Atas (A2)**:
   `(0,1528 × 0,9348) + (0,2618 × 1,0000) + (0,4436 × 1,0000) + (0,0526 × 1,0000) + (0,0892 × 0,8235) = 0,9743`
3. **Filet Paha Bawah (A3)**:
   `(0,1528 × 0,9773) + (0,2618 × 0,8000) + (0,4436 × 0,8000) + (0,0526 × 1,0000) + (0,0892 × 0,6471) = 0,8240`
4. **Filet Paha Utuh (A4)**:
   `(0,1528 × 0,9556) + (0,2618 × 0,8000) + (0,4436 × 1,0000) + (0,0526 × 1,0000) + (0,0892 × 0,7059) = 0,9146`
5. **Filet Tenderloin (A5)**:
   `(0,1528 × 0,7963) + (0,2618 × 1,0000) + (0,4436 × 1,0000) + (0,0526 × 0,5000) + (0,0892 × 0,4118) = 0,8901`
6. **Filet Tanpa Kulit (A6)**:
   `(0,1528 × 0,8600) + (0,2618 × 1,0000) + (0,4436 × 0,8000) + (0,0526 × 1,0000) + (0,0892 × 0,7647) = 0,8689`
7. **Filet Dengan Kulit (A7)**:
   `(0,1528 × 1,0000) + (0,2618 × 0,8000) + (0,4436 × 0,8000) + (0,0526 × 1,0000) + (0,0892 × 0,8824) = 0,8484`

---

### Langkah 3: Urutan Rekomendasi Akhir

Setelah diurutkan dari skor tertinggi ke terendah, inilah hasil rekomendasinya:

| Peringkat | Kode | Nama Produk Ayam Filet | Skor Akhir | Status Rekomendasi |
| :---: | :---: | :--- | :---: | :--- |
| **1** | **A1** | **Filet Dada (Breast Fillet)** | **0,9841** | **Sangat Direkomendasikan (Utama)** |
| 2 | A2 | Filet Paha Atas (Boneless Thigh) | 0,9743 | Sangat Direkomendasikan |
| 3 | A4 | Filet Paha Utuh | 0,9146 | Direkomendasikan |
| 4 | A5 | Filet Tenderloin | 0,8901 | Direkomendasikan |
| 5 | A6 | Filet Tanpa Kulit (Skinless Fillet) | 0,8689 | Cukup Direkomendasikan |
| 6 | A7 | Filet Dengan Kulit (Skin-on Fillet) | 0,8484 | Alternatif Pendukung |
| 7 | A3 | Filet Paha Bawah | 0,8240 | Alternatif Pendukung |

**Kesimpulan:**
Meskipun **Filet Dada (A1)** bukan yang paling murah (Rp 48.000/kg), produk ini menjadi **juara peringkat 1** karena mendapat nilai sempurna (5/5) pada dua kriteria yang paling dipentingkan pelanggan (**Kesegaran** dan **Kualitas**), serta memiliki **stok terbanyak (85 kg)**.
