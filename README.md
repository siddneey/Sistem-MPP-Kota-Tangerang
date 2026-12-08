# Sistem Antrean MPP Kota Tangerang

Aplikasi **Sistem Antrean Mal Pelayanan Publik (MPP) Kota Tangerang** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung pengelolaan antrean dan pemantauan pelayanan pada instansi yang tergabung dalam Mal Pelayanan Publik Kota Tangerang.

Aplikasi ini dirancang untuk membantu proses pengambilan nomor antrean, pengelolaan layanan, pemanggilan antrean, serta penyampaian informasi antrean kepada masyarakat secara terintegrasi.

---

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur Aplikasi](#fitur-aplikasi)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi dan Konfigurasi](#instalasi-dan-konfigurasi)
- [Struktur Database](#struktur-database)
- [Struktur Direktori](#struktur-direktori)
- [Deployment](#deployment)
- [Tentang CodeIgniter 4](#tentang-codeigniter-4)

---

## Tentang Aplikasi

Sistem Antrean MPP Kota Tangerang menyediakan beberapa bagian utama yang saling terintegrasi:

1. **Halaman Masyarakat** – Digunakan untuk mengambil nomor antrean sesuai instansi dan layanan yang tersedia.
2. **Panel Administrator** – Digunakan untuk mengelola data, konfigurasi, dan aktivitas operasional sistem.
3. **Panel Petugas** – Digunakan untuk mendukung pengelolaan dan pemanggilan antrean pada instansi masing-masing.
4. **Display Antrean** – Menampilkan informasi antrean secara visual dan mendukung pemanggilan antrean melalui audio.
5. **Subdisplay Antrean** – Menampilkan informasi antrean berdasarkan grup layanan tanpa pemanggilan audio.

## Fitur Aplikasi

### 1. Pengelolaan Antrean

- Pengambilan nomor antrean oleh masyarakat.
- Pengelompokan antrean berdasarkan instansi dan jenis antrean.
- Dukungan antrean biasa dan prioritas.
- Pengelolaan status dan riwayat pelayanan.
- Pemanggilan antrean dan pemanggilan ulang.
- Pengelolaan kuota layanan dan booking antrean.

### 2. Panel Administrator

- Dashboard pemantauan sistem.
- Pengelolaan data instansi.
- Pengelolaan data petugas.
- Pengaturan kelompok dan grup layanan.
- Pengaturan layar display.
- Pengelolaan hari libur nasional dan khusus MPP.
- Pemantauan laporan dan aktivitas login pengguna.
- Pengelolaan absensi petugas.

### 3. Panel Petugas

- Pemantauan antrean instansi.
- Pemanggilan nomor antrean.
- Pengelolaan proses pelayanan.
- Pemantauan status dan riwayat antrean.

### 4. Display Antrean

- Menampilkan nomor antrean yang sedang dilayani.
- Menampilkan nomor antrean berikutnya.
- Menampilkan informasi instansi dan loket pelayanan.
- Menampilkan informasi antrean berdasarkan kelompok dan grup.
- Mendukung pemanggilan antrean melalui audio.

### 5. Subdisplay Antrean

- Menampilkan informasi antrean berdasarkan grup layanan.
- Menampilkan status pelayanan secara visual.
- Menyediakan tampilan informasi antrean tanpa pemanggilan audio.

---

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman sisi server |
| CodeIgniter 4 | Framework pengembangan aplikasi web |
| MySQL | Sistem manajemen basis data |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan antarmuka |
| JavaScript | Interaksi dan pengelolaan tampilan dinamis |
| Composer | Dependency manager PHP |

---

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memenuhi persyaratan berikut:

| Komponen | Persyaratan |
|---|---|
| PHP | Versi 8.2 atau lebih tinggi |
| Composer | Terinstal |
| MySQL | Versi 8.0 atau kompatibel |
| Web Server | Apache atau Nginx |
| PHP Extensions | `intl`, `mbstring`, `mysqli`, `json`, dan `curl` |

Pastikan seluruh ekstensi PHP yang dibutuhkan telah diaktifkan sebelum menjalankan aplikasi.

---

## Instalasi dan Konfigurasi

### 1. Clone Repository

Unduh project dari repository GitHub:

```bash
git clone https://github.com/siddneey/Sistem-MPP-Kota-Tangerang.git
```

Masuk ke direktori project:

```bash
cd <NAMA_FOLDER_PROJECT>
```

### 2. Install Dependencies

Jalankan perintah berikut untuk memasang seluruh dependency yang dibutuhkan:

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `env` menjadi `.env`:

```bash
cp env .env
```

Pada Windows, file `env` juga dapat disalin secara manual dan diubah namanya menjadi `.env`.

Selanjutnya, sesuaikan konfigurasi pada file `.env`, terutama bagian URL aplikasi dan koneksi database.

Contoh konfigurasi:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = mpp_dev
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan hostname, username, password, dan port berdasarkan konfigurasi MySQL pada perangkat masing-masing.

### 4. Membuat Database

Buat database MySQL dengan nama:

```sql
CREATE DATABASE mpp_dev
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 5. Import Database

File export database disediakan dalam repository dengan nama:

```text
database/mpp_dev.sql
```

File tersebut berisi struktur tabel beserta data awal dan data yang terdapat pada saat proses export dilakukan.

**Melalui phpMyAdmin:**

1. Buka phpMyAdmin.
2. Pilih database `mpp_dev`.
3. Buka menu **Import**.
4. Pilih file `mpp_dev.sql`.
5. Jalankan proses import.

**Melalui Terminal:**

```bash
mysql -u root -p mpp_dev < database/mpp_dev.sql
```

Masukkan password MySQL ketika diminta. (Jika tidak ada password, maka hanya tekan Enter)

Pastikan proses import berhasil sebelum menjalankan aplikasi.

### 6. Menjalankan Aplikasi

Jalankan server development CodeIgniter 4 menggunakan perintah:

```bash
php spark serve
```

Secara default, aplikasi dapat diakses melalui alamat:

```text
http://localhost:8080
```

---

## Struktur Database

Database aplikasi menggunakan nama `mpp_dev` dengan sistem manajemen basis data MySQL.

Database mencakup tabel-tabel berikut:

| No. | Nama Tabel | Fungsi |
|---:|---|---|
| 1 | `antrean` | Menyimpan data nomor antrean |
| 2 | `grup` | Menyimpan pengelompokan layanan |
| 3 | `hari_libur` | Menyimpan data hari libur |
| 4 | `instansi` | Menyimpan data instansi |
| 5 | `ip_akses` | Menyimpan data IP yang diizinkan |
| 6 | `kelompok` | Menyimpan konfigurasi kelompok display |
| 7 | `kuota_instansi` | Menyimpan kuota layanan instansi |
| 8 | `layanan` | Menyimpan jenis layanan instansi |
| 9 | `log_user_login` | Menyimpan riwayat aktivitas login |
| 10 | `migrations` | Mencatat riwayat migrasi database |
| 11 | `riwayat_layanan` | Menyimpan riwayat proses pelayanan |
| 12 | `riwayat_panggilan` | Menyimpan riwayat pemanggilan antrean |
| 13 | `roles` | Menyimpan data hak akses pengguna |
| 14 | `sequence_antrean` | Mengelola urutan nomor antrean |
| 15 | `status_layar` | Menyimpan data status layar |
| 16 | `users` | Menyimpan data akun pengguna |

File export database disimpan dalam direktori `database/` dan dapat digunakan sebagai referensi struktur maupun data awal aplikasi.

---

## Struktur Direktori

Berikut merupakan gambaran struktur utama project CodeIgniter 4:

```text
project/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   ├── Models/
│   ├── Services/
│   └── Views/
│
├── database/
│   └── mpp_dev.sql
│
├── public/
│   ├── assets/
│   └── index.php
│
├── tests/
├── writable/
│
├── .env
├── composer.json
├── composer.lock
├── env
├── spark
└── README.md
```

Struktur di atas merupakan gambaran direktori utama. Beberapa direktori dan file lainnya tetap mengikuti struktur bawaan CodeIgniter 4.

---

## Deployment

Untuk menjalankan aplikasi pada lingkungan server produksi, perhatikan beberapa hal berikut:

1. Pastikan seluruh dependency telah terpasang.
2. Sesuaikan konfigurasi `.env` dengan lingkungan server.
3. Gunakan konfigurasi `CI_ENVIRONMENT = production`.
4. Sesuaikan koneksi database dengan server MySQL yang digunakan.
5. Pastikan direktori `writable/` memiliki izin akses yang sesuai.
6. Arahkan document root web server ke direktori `public/`, bukan ke direktori utama project.

**Catatan Keamanan:**

- Jangan mengunggah file `.env` yang berisi kredensial atau informasi sensitif ke repository publik.
- Jangan membagikan password akun administrator maupun petugas secara terbuka.
- Pastikan data pada database export telah diperiksa dan memperoleh izin untuk dibagikan sebelum digunakan pada lingkungan publik.
- Gunakan konfigurasi keamanan yang sesuai untuk lingkungan produksi.

---

## Tentang CodeIgniter 4

Aplikasi ini dikembangkan menggunakan **CodeIgniter 4**, sebuah framework PHP full-stack yang ringan, cepat, fleksibel, dan aman.

CodeIgniter menyediakan berbagai fitur untuk membantu pengembangan aplikasi web, termasuk routing, controller, model, database, validation, dan library pendukung lainnya.

Informasi lebih lanjut mengenai framework dapat ditemukan melalui tautan berikut:

- [Website Resmi CodeIgniter](https://codeigniter.com)
- [Dokumentasi CodeIgniter 4](https://codeigniter.com/user_guide/)
- [Repository CodeIgniter 4](https://github.com/codeigniter4/CodeIgniter4)

### Instalasi dan Pembaruan Framework

Project ini menggunakan CodeIgniter 4 yang dikelola melalui Composer.

Untuk memasang dependency pada project yang sudah tersedia, gunakan:

```bash
composer install
```

Apabila ingin memperbarui dependency framework, jalankan:

```bash
composer update
```

Sebelum melakukan pembaruan, periksa terlebih dahulu release notes CodeIgniter 4 untuk mengetahui perubahan yang mungkin memengaruhi aplikasi, khususnya pada direktori `app/`.

### Konfigurasi `index.php`

Pada CodeIgniter 4, file `index.php` berada di dalam direktori `public/`, bukan pada direktori utama project.

Penempatan ini bertujuan untuk meningkatkan keamanan dan memisahkan file yang dapat diakses melalui web dari komponen internal aplikasi.

Oleh karena itu, konfigurasi web server harus diarahkan ke direktori `public/` dan tidak langsung ke direktori utama project.

### Server Requirements

CodeIgniter 4 membutuhkan PHP versi 8.2 atau lebih tinggi beserta ekstensi yang sesuai.

Ekstensi yang dibutuhkan antara lain:

- `intl`
- `mbstring`
- `json`
- `mysqli` untuk penggunaan database MySQL
- `curl` apabila menggunakan fitur HTTP CURLRequest

Untuk informasi persyaratan dan panduan lebih lengkap, silakan merujuk pada [CodeIgniter 4 User Guide](https://codeigniter.com/user_guide/).

---

**Sistem Antrean MPP Kota Tangerang**