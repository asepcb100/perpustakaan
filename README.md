# 📚 LiterasiDigital
### Sistem Informasi Perpustakaan & Manajemen Inventaris Buku Sekolah

<p align="center">
  **Kelola Koleksi Buku. Pantau Inventaris. Bangun Ekosistem Literasi Digital.**
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Status-Development-0D9488?style=for-the-badge" />
</p>

---

## Overview

**LiterasiDigital** adalah sistem informasi perpustakaan sekolah yang dirancang untuk membantu sekolah mengelola seluruh koleksi buku secara terintegrasi, terstruktur, dan terdokumentasi.

Sistem ini tidak hanya berfokus pada layanan peminjaman dan pengembalian buku, tetapi juga memberikan perhatian khusus pada pengelolaan aset buku sekolah, mulai dari proses pengadaan, penerimaan, pencatatan inventaris, distribusi, pemantauan kondisi, hingga stock opname.

Setiap eksemplar buku dapat memiliki identitas inventaris tersendiri yang dilengkapi nomor inventaris dan QR Code sehingga memudahkan proses identifikasi dan pelacakan.

## ✨ Key Features

### 📖 Book Management
- Pengelolaan katalog dan master data buku.
- Klasifikasi dan kategori buku.
- Informasi penulis, penerbit, dan tahun terbit.
- Pengelolaan jumlah koleksi buku.

### 🏷️ Book Inventory Management
- Pencatatan inventaris setiap eksemplar buku.
- Nomor inventaris unik.
- QR Code untuk identifikasi buku.
- Pencatatan lokasi dan rak penyimpanan.
- Pemantauan kondisi buku.
- Riwayat perubahan dan perpindahan inventaris.

### 📦 Procurement & Acquisition
- Pencatatan pengadaan buku.
- Dokumentasi sumber pengadaan.
- Pencatatan tahun anggaran.
- Pendataan buku yang berasal dari Dana BOS.
- Riwayat penerimaan buku.

### 🔄 Circulation Management
- Pengelolaan peminjaman dan pengembalian.
- Riwayat transaksi sirkulasi.
- Pemantauan status buku.

### 👥 Membership Management
- Pengelolaan data anggota perpustakaan.
- Persetujuan keanggotaan.
- Pengelolaan status anggota.

### 📊 Stock Opname
- Pemeriksaan fisik koleksi buku.
- Pencocokan data sistem dengan kondisi aktual.
- Identifikasi buku hilang, rusak, atau tidak ditemukan.
- Dokumentasi hasil pemeriksaan inventaris.

### 📈 Reporting & Monitoring
- Laporan koleksi buku.
- Laporan inventaris.
- Laporan pengadaan.
- Monitoring kondisi buku.
- Riwayat aktivitas pengelolaan.

## 🎯 System Objectives

LiterasiDigital dikembangkan untuk membantu sekolah:

1. Memiliki database seluruh koleksi buku sekolah.
2. Mengetahui jumlah dan lokasi setiap eksemplar buku.
3. Menelusuri sumber dan tahun pengadaan buku.
4. Mempermudah identifikasi menggunakan QR Code.
5. Meminimalkan kehilangan data inventaris.
6. Mempermudah pelaksanaan stock opname.
7. Meningkatkan transparansi pengelolaan aset buku sekolah.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend Framework |
| PHP | Server-side Programming |
| MySQL | Relational Database |
| Vite | Frontend Build Tool |
| Tailwind CSS | UI Styling |
| JavaScript | Frontend Interaction |

*Stack dapat disesuaikan dengan implementasi aktual repository.*

## 🚀 Installation

### Requirements

- PHP
- Composer
- MySQL / MariaDB
- Node.js & NPM
- Git

### 1. Clone Repository

```bash
git clone https://github.com/asepcb100/perpustakaan.git
```

```bash
cd perpustakaan
```

### 2. Install Dependencies

```bash
composer install
```

```bash
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`.

```env
APP_NAME=LiterasiDigital
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migration

```bash
php artisan migrate
```

### 6. Build Frontend Assets

```bash
npm run build
```

Untuk development:

```bash
npm run dev
```

### 7. Run Application

```bash
php artisan serve
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

## 📂 Project Structure

```text
app/
├── Http/
├── Models/
└── Providers/

database/
├── migrations/
├── seeders/
└── factories/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
└── console.php

public/
storage/
tests/
```

## 🔐 User Access

Sistem dirancang dengan pembagian akses operasional:

| Role | Responsibility |
|---|---|
| Admin Inventaris | Pengelolaan data dan inventaris buku sekolah |
| Petugas Perpustakaan | Operasional layanan dan pengelolaan perpustakaan |

## 🗺️ Development Roadmap

- [x] Core Laravel application
- [x] Book management foundation
- [x] Member management foundation
- [x] Reading history
- [x] Site visit recording
- [x] Book import
- [x] Stocktake foundation
- [ ] Enhanced QR Code inventory
- [ ] Advanced inventory tracking
- [ ] Comprehensive reporting
- [ ] Inventory analytics dashboard

## 🔒 Security

- Environment configuration melalui `.env`.
- Authentication dan authorization.
- Validasi input.
- Pengelolaan hak akses pengguna.
- Pencatatan aktivitas sistem.

## 👨‍💻 Developer

**Developed by Baraka IT Digital**

Building practical digital solutions for education and business.

---

<p align="center">
  **LiterasiDigital**
  <br />
  <i>Digitalize Library. Organize Knowledge. Empower Education.</i>
</p>