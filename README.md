# 📚 LiterasiDigital

### Digital Library & School Book Inventory Management System

<p align="center">
  <strong>Transforming School Libraries into a Digital Ecosystem.</strong>
  <br>
  Mengelola koleksi buku, inventaris, dan layanan perpustakaan sekolah dalam satu sistem terintegrasi.
</p>

<p align="center">
  <img src="screenshoots/1.png" width="100%" alt="LiterasiDigital Application">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Vite-Build_Tool-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/Status-Development-0D9488?style=for-the-badge" alt="Development">
</p>

<p align="center">
  <a href="#overview">Overview</a> •
  <a href="#features">Features</a> •
  <a href="#application-preview">Preview</a> •
  <a href="#installation">Installation</a> •
  <a href="#technology-stack">Technology</a>
</p>

---

## Overview

**LiterasiDigital** adalah aplikasi Sistem Informasi Perpustakaan Sekolah yang dirancang untuk membantu institusi pendidikan mengelola koleksi buku, inventaris, keanggotaan, dan aktivitas perpustakaan secara digital.

Lebih dari sekadar aplikasi peminjaman buku, LiterasiDigital mengintegrasikan pengelolaan inventaris buku sekolah dengan layanan perpustakaan dalam satu platform.

Setiap koleksi buku dapat dikelola melalui pencatatan identitas, jumlah eksemplar, kondisi, lokasi penyimpanan, serta riwayat pengelolaannya.

Sistem ini juga mendukung pencatatan sumber pengadaan buku, termasuk buku yang diperoleh melalui pembelian sekolah maupun bantuan pemerintah.

### Our Vision

Membangun ekosistem perpustakaan sekolah yang lebih modern, transparan, terorganisasi, dan mudah dipantau melalui teknologi digital.

## Features

### 📚 1. Book Management

Pengelolaan data katalog buku secara terstruktur.

- Master data buku.
- Kategori dan klasifikasi buku.
- Informasi judul, penulis, penerbit, dan tahun terbit.
- Pengelolaan koleksi buku.
- Import data buku.

### 🏷️ 2. Book Inventory Management

Pengelolaan inventaris buku sekolah secara lebih terperinci.

- Pencatatan identitas inventaris buku.
- Nomor inventaris.
- Identifikasi koleksi.
- Pemantauan kondisi buku.
- Pengelolaan lokasi penyimpanan.
- Dokumentasi data inventaris.

### 📦 3. Procurement & Book Acquisition

Pencatatan asal-usul pengadaan buku untuk mendukung transparansi inventaris sekolah.

- Pencatatan penerimaan buku.
- Dokumentasi sumber pengadaan.
- Pencatatan tahun pengadaan.
- Pengelolaan informasi asal perolehan.
- Riwayat pengadaan buku.

### 👥 4. Membership Management

Pengelolaan keanggotaan perpustakaan sekolah.

- Registrasi anggota.
- Pengelolaan data anggota.
- Persetujuan keanggotaan.
- Pengelolaan status anggota.
- Pemulihan data anggota.

### 🔄 5. Library Circulation

Pengelolaan aktivitas layanan perpustakaan.

- Pencatatan peminjaman.
- Pengembalian buku.
- Riwayat transaksi.
- Riwayat membaca.
- Monitoring aktivitas anggota.

### 📊 6. Stock Opname

Fasilitas pemeriksaan fisik koleksi buku untuk memastikan kesesuaian antara data sistem dengan kondisi aktual.

- Pencatatan kegiatan stock opname.
- Pemeriksaan koleksi buku.
- Identifikasi buku yang ditemukan.
- Identifikasi buku yang tidak ditemukan.
- Dokumentasi hasil pemeriksaan.
- Monitoring kondisi inventaris.

### 📈 7. Reporting & Monitoring

Menyediakan informasi untuk membantu sekolah memantau pengelolaan perpustakaan dan koleksi buku.

- Monitoring koleksi buku.
- Monitoring anggota.
- Riwayat aktivitas perpustakaan.
- Informasi inventaris.
- Data kunjungan perpustakaan.

---

## Application Preview

Berikut beberapa tampilan antarmuka aplikasi LiterasiDigital.

### 01 — Application Interface

<p align="center">
  <img src="screenshoots/1.png" width="100%" alt="LiterasiDigital Application Interface">
</p>

### 02 — Dashboard

<p align="center">
  <img src="screenshoots/2.png" width="100%" alt="LiterasiDigital Dashboard">
</p>

### 03 — Book Management

<p align="center">
  <img src="screenshoots/3.png" width="100%" alt="Book Management">
</p>

### 04 — Inventory Management

<p align="center">
  <img src="screenshoots/4.png" width="100%" alt="Book Inventory Management">
</p>

### 05 — Membership Management

<p align="center">
  <img src="screenshoots/5.png" width="100%" alt="Library Membership Management">
</p>

### 06 — Stock Opname

<p align="center">
  <img src="screenshoots/6.png" width="100%" alt="Stock Opname">
</p>

---

## Technology Stack

LiterasiDigital dibangun menggunakan teknologi web modern.

| Technology | Description |
|---|---|
| Laravel | Backend application framework |
| PHP | Server-side programming language |
| MySQL / MariaDB | Relational database |
| Vite | Frontend asset bundler |
| Tailwind CSS | Utility-first CSS framework |
| JavaScript | Frontend interaction |
| Composer | PHP dependency management |
| NPM | JavaScript package management |

*Teknologi frontend dan versi dependency mengikuti konfigurasi aktual repository.*

---

## System Architecture

Secara konseptual, sistem terdiri dari beberapa komponen utama:

```text
LiterasiDigital
│
├── Authentication & Authorization
│
├── Dashboard
│
├── Library Management
│   ├── Book Catalog
│   ├── Categories
│   ├── Book Import
│   └── Reading History
│
├── Inventory Management
│   ├── Book Inventory
│   ├── Acquisition Records
│   ├── Inventory Tracking
│   └── Stock Opname
│
├── Membership Management
│   ├── Member Registration
│   ├── Member Approval
│   └── Member Restoration
│
├── Library Services
│   ├── Circulation
│   ├── Library Visits
│   └── Reading Activities
│
└── Reporting & Monitoring
```

---

## Installation

Ikuti langkah berikut untuk menjalankan LiterasiDigital di lingkungan development lokal.

### Requirements

Pastikan perangkat sudah memiliki:

- PHP sesuai versi yang dibutuhkan dependency Laravel.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Git.

### 1. Clone Repository

```bash
git clone https://github.com/asepcb100/perpustakaan.git
```

Masuk ke direktori project:

```bash
cd perpustakaan
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure Environment

Salin file environment:

```bash
cp .env.example .env
```

Pada Windows PowerShell, gunakan:

```powershell
Copy-Item .env.example .env
```

Sesuaikan konfigurasi database pada `.env`:

```env
APP_NAME=LiterasiDigital
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Buat database bernama `perpustakaan` terlebih dahulu melalui MySQL atau phpMyAdmin.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Build Frontend Assets

Untuk development:

```bash
npm run dev
```

Untuk production:

```bash
npm run build
```

### 8. Run Application

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

---

## Project Structure

Struktur direktori utama aplikasi Laravel:

```text
perpustakaan/
│
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
│
├── tests/
│
├── screenshoots/
│   ├── 1.png
│   ├── 2.png
│   ├── 3.png
│   ├── 4.png
│   ├── 5.png
│   └── 6.png
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## Development Roadmap

Pengembangan LiterasiDigital dilakukan secara bertahap.

- [x] Laravel application foundation
- [x] Book management foundation
- [x] Book import
- [x] Member management
- [x] Member approval
- [x] Member restoration
- [x] Reading history
- [x] Library visit recording
- [x] Stocktake foundation
- [ ] Enhanced QR Code inventory
- [ ] Advanced inventory tracking
- [ ] Comprehensive reporting
- [ ] Inventory analytics
- [ ] Further library automation

*Roadmap ini merupakan gambaran pengembangan dan bukan jaminan bahwa seluruh fitur telah tersedia pada versi saat ini.*

---

## Security

Keamanan aplikasi merupakan bagian penting dari pengembangan sistem.

Beberapa praktik yang diterapkan atau direkomendasikan:

- Penggunaan environment variables untuk konfigurasi sensitif.
- Authentication untuk akses aplikasi.
- Authorization untuk pembatasan hak akses.
- Validasi data pada proses input.
- Pengelolaan session dan akses pengguna.
- Penggunaan HTTPS pada deployment production.

**Important:** Jangan pernah mengunggah file `.env`, password database, API key, atau kredensial lainnya ke repository publik.

---

## Contribution

Pengembangan dan masukan untuk LiterasiDigital sangat terbuka.

Jika ingin memberikan kontribusi:

1. Fork repository.
2. Buat branch baru.
3. Implementasikan perubahan.
4. Commit perubahan.
5. Ajukan Pull Request.

Contoh:

```bash
git checkout -b feature/new-feature

git add .

git commit -m "Add new feature"

git push origin feature/new-feature
```

---

## License

Informasi lisensi dan ketentuan penggunaan aplikasi dapat ditambahkan sesuai kebijakan distribusi resmi LiterasiDigital.

---

## Developer

**Developed by Baraka IT Digital**

Building digital solutions for education and business.

---

<p align="center">
  <strong>LiterasiDigital</strong>
  <br>
  Digitalize Library. Organize Knowledge. Empower Education.
  <br><br>
  <sub>Empowering School Libraries Through Digital Innovation.</sub>
</p>