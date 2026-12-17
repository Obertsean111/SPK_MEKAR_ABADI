
# Sistem Pendukung Keputusan Prioritas Restock Produk
## CV Mekar Abadi – Metode ROC-SAW

![Laravel](https://img.shields.io/badge/Laravel-9-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Railway](https://img.shields.io/badge/Deployment-Railway-131415?logo=railway&logoColor=white)

## 📖 Deskripsi Proyek

Sistem Pendukung Keputusan (SPK) Prioritas Restock Produk merupakan aplikasi berbasis web yang dikembangkan untuk membantu CV Mekar Abadi dalam menentukan prioritas pengadaan kembali persediaan produk secara sistematis, objektif, dan terukur.

Sistem ini mengimplementasikan kombinasi metode Rank Order Centroid (ROC) dan Simple Additive Weighting (SAW). Metode ROC digunakan untuk menentukan bobot berdasarkan urutan tingkat kepentingan kriteria, sedangkan metode SAW digunakan untuk menghitung nilai preferensi dan menghasilkan pemeringkatan produk.

Hasil pemeringkatan digunakan sebagai rekomendasi bagi bagian Production Planning and Inventory Control (PPIC) dalam menentukan produk yang perlu diprioritaskan untuk restock.

## 🎯 Tujuan Pengembangan

- Membantu perusahaan menentukan prioritas restock produk.
- Mendukung pengambilan keputusan berdasarkan data historis.
- Mengurangi subjektivitas dalam menentukan prioritas restock.
- Mempermudah pengolahan data dan proses pemeringkatan produk.
- Meningkatkan efektivitas pengambilan keputusan oleh bagian PPIC.

## ✨ Fitur Utama

- Autentikasi pengguna.
- Dashboard dan visualisasi data.
- Pengelolaan data produk.
- Pengelolaan data penjualan.
- Pengelolaan data stok berdasarkan periode bulanan.
- Pengelolaan data kriteria.
- Import data penjualan melalui Excel atau CSV.
- Pemilihan periode perhitungan secara dinamis.
- Pembobotan kriteria menggunakan metode ROC.
- Normalisasi dan perhitungan preferensi menggunakan metode SAW.
- Pemeringkatan prioritas restock produk.
- Visualisasi lima produk dengan prioritas tertinggi.
- Penyimpanan riwayat hasil perhitungan.
- Pengelolaan hak akses pengguna.

## 📊 Metode Pengambilan Keputusan

### 1. Rank Order Centroid (ROC)

Metode ROC digunakan untuk menentukan bobot setiap kriteria berdasarkan urutan tingkat kepentingannya.

Rumus pembobotan ROC:

$$
W_k = \frac{1}{n}\sum_{i=k}^{n}\frac{1}{i}
$$

Keterangan:

- Wk = Bobot kriteria pada urutan ke-k.
- n = Jumlah kriteria.
- k = Urutan tingkat kepentingan kriteria.
- i = Indeks penjumlahan.

### 2. Simple Additive Weighting (SAW)

Metode SAW digunakan untuk menentukan nilai preferensi setiap alternatif melalui proses normalisasi dan penjumlahan terbobot.

Normalisasi kriteria benefit:

$$
r_{ij} = \frac{x_{ij}}{\max_i x_{ij}}
$$

Normalisasi kriteria cost:

$$
r_{ij} = \frac{\min_i x_{ij}}{x_{ij}}
$$

Perhitungan nilai preferensi:

$$
V_i = \sum_{j=1}^{n} w_j r_{ij}
$$

Keterangan:

- Vi = Nilai preferensi alternatif ke-i.
- wj = Bobot kriteria ke-j.
- rij = Nilai hasil normalisasi.
- xij = Nilai alternatif terhadap kriteria.
- n = Jumlah kriteria.

Alternatif dengan nilai preferensi tertinggi memperoleh peringkat prioritas restock tertinggi.

## ⚙️ Alur Sistem

```mermaid
flowchart TD
    A[Login Pengguna] --> B[Dashboard]
    B --> C[Pengelolaan Data Produk]
    B --> D[Pengelolaan Data Penjualan dan Stok]
    B --> E[Pengelolaan Kriteria]
    C --> F[Pemilihan Periode Perhitungan]
    D --> F
    E --> F
    F --> G[Pembentukan Matriks Keputusan]
    G --> H[Pembobotan ROC]
    H --> I[Normalisasi SAW]
    I --> J[Perhitungan Nilai Preferensi]
    J --> K[Pemeringkatan Produk]
    K --> L[Rekomendasi Prioritas Restock]
    L --> M[Penyimpanan Riwayat Perhitungan]
```

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel 9 | Framework backend |
| PHP 8.2 | Bahasa pemrograman |
| MySQL | Database management system |
| Blade | Template engine |
| Bootstrap 5 | Framework antarmuka |
| HTML | Struktur halaman |
| CSS | Desain antarmuka |
| JavaScript | Interaksi pengguna |
| Composer | PHP dependency manager |
| GitHub | Version control |
| Railway | Cloud deployment |

## 📁 Struktur Proyek

```text
SPK_MEKAR_ABADI/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 💻 Instalasi dan Konfigurasi

### 1. Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.2 atau versi yang kompatibel.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.

### 2. Clone Repository

```bash
git clone https://github.com/Obertsean111/SPK_MEKAR_ABADI.git
cd SPK_MEKAR_ABADI
```

### 3. Instalasi Dependency

```bash
composer install
npm install
npm run build
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows:

```bash
copy .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Kemudian generate application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```sql
CREATE DATABASE spk_restock;
```

Sesuaikan konfigurasi database pada file `.env`.

```env
APP_NAME="SPK Mekar Abadi"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_restock
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database

```bash
php artisan migrate
php artisan db:seed
```

### 7. Menjalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi melalui browser:

http://localhost:8000

## 🌐 Live Demo

Aplikasi telah dideploy menggunakan layanan cloud Railway.

**Link Aplikasi:**

https://spkmekarabadi-production.up.railway.app

## 📸 Dokumentasi Aplikasi

Beberapa halaman utama pada aplikasi:

- Halaman Login.
- Halaman Dashboard.
- Halaman Data Produk.
- Halaman Data Penjualan.
- Halaman Data Stok.
- Halaman Data Kriteria.
- Halaman Perhitungan ROC-SAW.
- Halaman Hasil Pemeringkatan.
- Halaman Riwayat Perhitungan.

## 🔒 Keamanan Sistem

- Autentikasi pengguna.
- Pembatasan hak akses berdasarkan peran pengguna.
- Validasi data masukan.
- Enkripsi password pengguna.
- Perlindungan Cross-Site Request Forgery (CSRF).
- Penyimpanan konfigurasi sensitif melalui environment variables.

## 📝 Batasan Sistem

Sistem ini berfungsi sebagai alat pendukung pengambilan keputusan dalam menentukan prioritas restock produk.

Hasil pemeringkatan merupakan rekomendasi bagi pihak perusahaan dan tidak secara otomatis melakukan pembelian atau pengadaan produk. Keputusan akhir tetap berada pada pihak yang berwenang di perusahaan.

## 👨‍💻 Pengembang

**Obert Sean**

- Program Studi: Sistem Informasi
- Jenis Proyek: Tugas Akhir
- Objek Penelitian: CV Mekar Abadi
- Metode: Rank Order Centroid (ROC) dan Simple Additive Weighting (SAW)
- GitHub: [Obertsean111](https://github.com/Obertsean111)

## 📄 Hak Cipta

Copyright © Obert Sean.

Aplikasi ini dikembangkan untuk keperluan penelitian akademik dan mendukung proses pengambilan keputusan prioritas restock produk pada CV Mekar Abadi.

---

**Sistem Pendukung Keputusan Prioritas Restock Produk CV Mekar Abadi | ROC-SAW**

## 📸 Dokumentasi Aplikasi

### Halaman Login
![Login](screenshots/login.png)

### Halaman Dashboard
![Dashboard](screenshots/dashboard.png)

### Halaman Data Produk
![Data Produk](screenshots/produk.png)

### Halaman Data Penjualan
![Data Penjualan](screenshots/penjualan.png)

### Halaman Data Stok
![Data Stok](screenshots/stok.png)

### Halaman Perhitungan ROC-SAW
![Perhitungan](screenshots/perhitungan.png)

### Halaman Hasil Pemeringkatan
![Ranking](screenshots/ranking.png)

### Halaman Riwayat Perhitungan
![History](screenshots/history.png)
