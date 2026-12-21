# Rancangan Sistem Manajemen Perpustakaan Sekolah (Single-Tenant)

## 1. Ringkasan

Sistem manajemen operasional dan inventarisasi aset perpustakaan sekolah berbasis **Single-Tenant (di-install mandiri untuk satu sekolah)** menggunakan standar kunci utama **UUID (`CHAR(36)`)** di seluruh entitas database. Sistem dilengkapi profil identitas resmi sekolah (logo, NPSN, struktur organisasi pengelola perpustakaan, nama & NIP Kepala Sekolah serta Kepala Perpustakaan), dukungan kartu anggota multi-teknologi (**RFID UID, Barcode Code128, dan QR Code**), pengelolaan Dana BOS, Buku Induk Perpustakaan, Katalog Buku Pemerintah (SIBI), sirkulasi harian maupun paket tahun ajaran, stok opname, Berita Acara Penghapusan aset buku, absensi kunjungan mandiri (Kiosk) & rombongan kelas, serta REST API untuk integrasi mobile/scanner.

**Keputusan arsitektur & teknologi:**

* **Model Instalasi:** Single-Tenant (satu database untuk satu sekolah dengan tabel konfigurasi profil sekolah `school_profile` dan struktur pengelola `school_structures`).

* **Standar Primary Key:** Seluruh tabel utama menggunakan **UUID (`CHAR(36)`)** (`HasUuids` di Laravel Eloquent) untuk keamanan ID, mencegah enumerasi URL, serta memudahkan sinkronisasi data dengan perangkat scanner/API eksternal.

* **Identifikasi Kartu Multi-Metode:** Setiap kartu anggota mendukung **3 metode pemindaian sekaligus** (`rfid_uid`, `barcode`, dan `qr_token`). Baik di layar **Kiosk Absensi Kunjungan** maupun di meja **Transaksi Peminjaman**, petugas atau siswa cukup menempelkan/memindai kartu (RFID tap, laser barcode, atau kamera QR) pada satu kolom input/endpoint yang sama.

* **Pengguna Sistem:** Dikelola dan dioperasikan oleh **Admin Sekolah** (Kepala Perpustakaan/Operator) dan **Petugas Perpustakaan**. Siswa/guru (`members`) bersifat data master (tanpa akun login), namun dapat mengakses **Katalog Publik OPAC** (`/katalog`), layar **Kiosk Absen Kunjungan** (`/absen`), dan *scan* QR buku/kartu tanpa login.

* **Stack Teknologi:** **Laravel + Laravel Breeze (Blade + Alpine.js + Tailwind CSS) + Laravel Sanctum (REST API) + MySQL/MariaDB + PWA**.

## 2. Peran Pengguna

| Peran | Hak Akses | 
| ----- | ----- | 
| **Admin** | Semua fitur: kelola akun petugas, profil & identitas sekolah (logo, NPSN, struktur organisasi perpustakaan, TTD Kepala Sekolah/Kepala Perpus), PIN Kiosk kunjungan, aturan pinjam/denda, hari libur, persetujuan Berita Acara Penghapusan, laporan BOS & Buku Induk, serta kelola token API Sanctum. | 
| **Petugas** | Operasional harian: kelola anggota & registrasi kartu RFID/Barcode/QR, katalog buku & impor SIBI, penerimaan buku BOS, transaksi pinjam/kembali (reguler & paket kelas), denda, stok opname, kunjungan rombongan/tamu, dan pembuatan draf penghapusan buku. | 
| **Publik / Siswa** | Tanpa Login (OPAC, QR, & Kiosk): cari katalog buku (`/katalog`), baca/putar buku digital SIBI, *scan* QR sampul buku (`/c/{qr_token}`) dan kartu anggota (`/m/{qr_token}`), lihat profil & struktur pengelola perpustakaan, serta absensi mandiri di layar Kiosk (`/absen`) via RFID/Barcode/QR. | 

## 3. Modul Utama

 1. **Identitas Sekolah & Struktur Pengelola**: pengaturan nama sekolah, NPSN, jenjang, alamat, kontak, upload logo sekolah, nama & NIP Kepala Sekolah dan Kepala Perpustakaan (untuk kop surat & blok TTD otomatis), **tabel struktur organisasi perpustakaan** (Penanggung Jawab, Kepala Perpustakaan, Layanan Teknis, Layanan Pemustaka, TI/Sirkulasi), serta PIN Kiosk.

 2. **Autentikasi & Pengguna (Web & API)**: login web via Laravel Breeze, autentikasi token mobile/scanner via Laravel Sanctum (`/api/v1/auth/login`), ganti password, dan manajemen petugas.

 3. **Anggota & Kartu Multi-Identitas**: pendaftaran siswa/guru/rombel, kartu anggota yang mendukung **RFID (`rfid_uid`), Barcode (`barcode`), dan QR Code (`qr_token`)**, masa berlaku, status aktif/suspend (tanpa akun login).

 4. **Katalog Buku & Impor SIBI**: katalog lokal dan fitur impor/sinkronisasi buku teks Kurikulum Merdeka (SIBI Kemendikbudristek, lengkap dengan `cover_url`, edisi, jenjang, format cetak/PDF/audio), rak, eksemplar, dan data perolehan BOS.

 5. **Peminjaman & Sirkulasi**: pinjam reguler (scan kartu RFID/Barcode/QR + scan buku), **peminjaman massal paket 1 tahun ajaran (per kelas)**, pengembalian, perpanjangan, hitung jatuh tempo otomatis, dan pencatatan kunjungan otomatis (*auto-visit*).

 6. **Hari Libur & Kalender**: libur nasional, libur sekolah, hari tutup mingguan.

 7. **Denda & Sanksi**: hitung otomatis berdasarkan hari buka, pembayaran, pembebasan denda, dan sanksi bertahap.

 8. **Reservasi**: antrean buku cetak yang sedang tidak tersedia (`tersedia = 0`).

 9. **Stok Opname**: sesi audit fisik per rak/ruangan dan konversi selisih ke draf penghapusan.

10. **Pengadaan, Penerimaan BOS & Buku Induk**: permintaan pembelian, pencatatan buku masuk dari Dana BOS/hibah, status pemenuhan, serta cetak **Buku Induk Perpustakaan** standar dinas.

11. **Penghapusan Aset & Kartu Pergerakan**: pelacakan mutasi per eksemplar dan per judul, pengajuan draf hingga pengesahan **Berita Acara Penghapusan Buku** (rusak berat/hilang/usang) untuk audit aset BOS.

12. **Kunjungan & Literasi Kelas**: absensi mandiri via layar Kiosk ber-PIN (`/absen`) cukup tap RFID atau scan Barcode/QR, absensi kunjungan rombongan kelas literasi, pencatatan tamu luar, papan peringkat pengunjung teraktif, dan cetak piagam penghargaan.

13. **Laporan, Katalog OPAC Publik & REST API**.

## 4. Aturan Bisnis

### 4.1 Jenis anggota dan aturan pinjam (bisa diatur di Pengaturan)

| Jenis anggota | Maks. buku | Durasi pinjam | Maks. perpanjangan | Denda/hari | 
| ----- | ----- | ----- | ----- | ----- | 
| Siswa | 3 | 7 hari | 1 kali | Rp1.000 | 
| Guru / Staf | 5 | 14 hari | 2 kali | Rp1.000 | 
| Paket Kelas (Rombel) | 40 | Akhir Tahun Ajaran | 0 kali | Rp0 (wajib lunas sebelum rapor) | 

### 4.2 Aturan peminjaman & identifikasi kartu otomatis

* **Resolusi Kartu Otomatis (`MemberLookupService`):** Saat kartu dipindai di meja transaksi atau Kiosk absensi, input dari pembaca RFID USB (keyboard wedge), barcode scanner, maupun kamera QR diterima oleh satu kolom/endpoint yang sama. Sistem mencocokkan kode masuk secara berurutan ke:

  1. `members.rfid_uid` (UID kartu RFID, mis. `04A29B1C3D`)

  2. `members.barcode` (Nomor kartu/NIS/NIP Code128, mis. `AG-2026-00045`)

  3. `members.qr_token` (Token acak dari QR Code, baik string token mentah maupun hasil ekstraksi URL `/m/{qr_token}`)

* Anggota harus berstatus **aktif** dan masa berlaku keanggotaan belum habis.

* Anggota tidak boleh punya denda belum lunas melebihi batas (contoh: Rp10.000).

* Anggota tidak boleh melebihi batas jumlah buku yang sedang dipinjam.

* Eksemplar buku harus berstatus **tersedia** (`location = 'di_rak'` dan `condition_ = 'baik'`, bukan dipinjam, rusak, hilang, diusulkan hapus, atau ditahan untuk reservasi orang lain).

* Buku kategori "Referensi" tidak boleh dibawa pulang.

* **Buku Digital / Audio (SIBI):** Buku dengan format `pdf` atau `audio` yang hanya berupa berkas/tautan digital tidak memerlukan eksemplar fisik (`book_copies`), tidak mengurangi kuota pinjam fisik, dan dapat langsung diakses/diunduh/diputar melalui halaman Katalog OPAC Publik via `file_url`.

### 4.3 Perhitungan jatuh tempo dengan hari libur

Jatuh tempo dihitung dari **hari kerja perpustakaan sekolah**, bukan hari kalender biasa:

1. Mulai dari tanggal pinjam, tambahkan durasi pinjam (hari)—atau gunakan tanggal tetap **Akhir Tahun Ajaran** jika transaksi bertipe peminjaman paket tahunan.

2. Jika tanggal jatuh tempo jatuh pada **hari tutup** (misalnya Minggu) atau **hari libur**, geser ke **hari buka berikutnya**.

Alternatif (pilih satu lewat pengaturan):

* **Mode A: Geser jatuh tempo.** Durasi tetap hari kalender, jika jatuh di hari libur maka geser ke hari buka berikutnya. (Default, paling sederhana.)

* **Mode B: Hitung hari kerja saja.** Hari libur tidak dihitung sebagai bagian durasi sama sekali.

Pseudocode Mode A:

```
fungsi hitung_jatuh_tempo(tanggal_pinjam, durasi_hari):
    jatuh_tempo = tanggal_pinjam + durasi_hari
    selama hari_tutup(jatuh_tempo) atau hari_libur(jatuh_tempo):
        jatuh_tempo = jatuh_tempo + 1 hari
    kembalikan jatuh_tempo

```

### 4.4 Perhitungan denda

* Denda dihitung per hari keterlambatan **hanya untuk hari buka** (hari libur dan hari tutup tidak dihitung).

* Denda = jumlah hari terlambat × tarif denda per hari × jumlah buku.

* Denda dibatasi maksimal (contoh: tidak lebih dari harga buku).

* **Buku hilang:** denda = **harga pengganti** + **biaya administrasi** (`lost_book_admin_fee` di pengaturan). Harga pengganti memakai harga katalog/HET (`books.price`); jika kosong, memakai harga beli eksemplar itu (`book_copies.purchase_price`); jika keduanya kosong, petugas mengisi manual dan alasannya dicatat (bagian 17.1). Jika siswa mengganti dengan buku fisik baru yang sama, petugas mencatat penggantian melalui kartu pergerakan (`diganti_baru`).

* **Buku rusak:** denda ditentukan petugas.

```
fungsi hitung_denda(jatuh_tempo, tanggal_kembali, tarif):
    hari_terlambat = 0
    untuk setiap tanggal dari (jatuh_tempo + 1) sampai tanggal_kembali:
        jika bukan hari_tutup(tanggal) dan bukan hari_libur(tanggal):
            hari_terlambat += 1
    kembalikan hari_terlambat × tarif

```

### 4.5 Perpanjangan

* Hanya boleh jika buku belum jatuh tempo (atau toleransi 0 hari).

* Tidak boleh jika buku sedang direservasi anggota lain.

* Tidak boleh melebihi batas perpanjangan per jenis anggota.

* Jatuh tempo baru dihitung dari tanggal perpanjangan (atau dari jatuh tempo lama, sesuai pengaturan) memakai aturan 4.3.

### 4.6 Reservasi

* Hanya berlaku untuk buku cetak yang memiliki eksemplar fisik, dan saat ini **tidak memiliki eksemplar tersedia** (`tersedia = 0`), baik karena semuanya sedang dipinjam maupun sedang dalam perbaikan.

* Antrean berdasarkan urutan waktu (FIFO).

* Saat buku dikembalikan, eksemplar ditahan untuk antrean pertama selama 2 hari buka (`reservation_hold_days`). Jika tidak diambil, reservasi hangus dan lanjut ke antrean berikutnya.

### 4.7 Denda tersimpan (snapshot)

Denda dicatat sebagai baris tetap di tabel `fines` **saat buku dikembalikan** (lengkap dengan `rate_applied`, `admin_fee`, `late_days`, dan `due_date_ref`). Denda tidak dihitung ulang setiap dibuka, sehingga perubahan tarif di kemudian hari tidak mengubah denda lama.

### 4.8 Sanksi bertahap

Selain denda uang, sistem memberi sanksi otomatis:

| Kondisi | Sanksi | 
| ----- | ----- | 
| Terlambat 1 sampai 2 kali dalam 90 hari | Peringatan (tampil di layar transaksi dan dikirim lewat notifikasi) | 
| Terlambat 3 kali dalam 90 hari (angka bisa diatur) | Suspend 7 hari: tidak bisa meminjam, masih bisa mengembalikan dan bayar denda | 
| Pelanggaran berulang setelah suspend | Suspend lebih lama, keputusan petugas/admin | 

* **Aturan hitung *strike*:** Dihitung berdasarkan **kejadian pengembalian terlambat per tanggal kembali** (bukan per item buku). Jika anggota meminjam 3 buku sekaligus dan mengembalikannya terlambat bersamaan di hari yang sama, kejadian tersebut dihitung sebagai **1 kali** pelanggaran keterlambatan.

* Sanksi tercatat di `member_sanctions` dengan `suspended_until` di tabel anggota.

* Admin dapat mencabut sanksi (wajib mengisi alasan, tercatat di log).

### 4.9 Peminjaman massal & sirkulasi paket tahun ajaran (kelas/kelompok)

* Kelompok/rombel didaftarkan sebagai anggota dengan `is_group = TRUE`, memakai jenis anggota khusus (batas pinjam lebih besar, misalnya 40 buku) dan `contact_person` (wali kelas/guru), atau dipinjamkan langsung ke masing-masing siswa dengan mode **Pinjam Paket Semester/Tahun Ajaran**.

* Satu transaksi dapat berisi banyak eksemplar (scan beruntun).

* Pengembalian bisa sebagian: buku yang belum kembali tetap tercatat sebagai pinjaman aktif dan menjadi syarat bebas pustaka saat kenaikan kelas / kelulusan.

### 4.10 Libur mendadak dan hitung ulang jatuh tempo

Jika libur baru ditambahkan (misalnya libur sekolah/keagamaan yang diumumkan mendadak) padahal ada pinjaman aktif:

1. Sistem mencari pinjaman aktif yang jatuh temponya terdampak.

2. Jatuh tempo dihitung ulang dengan aturan 4.3.

3. `due_date_original` tetap tersimpan, alasan penyesuaian ditulis di `adjust_note`, dan perubahan dicatat di log.

4. Anggota/wali murid terdampak menerima pemberitahuan (jika notifikasi aktif).

5. Pinjaman yang sudah lewat jatuh tempo **sebelum** libur ditambahkan tidak diubah jatuh temponya. Namun, karena `FineCalculator` selalu mengecek tabel `holidays` secara dinamis saat menghitung keterlambatan (aturan 4.4), tanggal libur mendadak tersebut otomatis **tidak ikut dihitung** sebagai hari denda.

Petugas melihat pratinjau ("12 pinjaman akan digeser") sebelum menyimpan libur baru.

### 4.11 Jam operasional per hari

* Tabel `library_hours` menyimpan hari buka/tutup dan jam buka-tutup tiap hari (mis. Jumat tutup lebih awal).

* Hari dengan `is_closed = TRUE` diperlakukan sebagai hari tutup pada perhitungan jatuh tempo dan denda.

### 4.12 Konsistensi Status Eksemplar (State Machine)

Untuk mencegah status yang bertentangan pada `book_copies`, ketersediaan buku diatur terpusat melalui `MovementLogger`:

* Kolom `location` menyimpan posisi fisik aktual (`di_rak`, `dipinjam`, `ditahan`, `perbaikan`, `hilang`, `usulan_hapus`, `dihapus`).

* Kolom `condition_` menyimpan kondisi fisik (`baik`, `rusak`, `hilang`).

* **Aturan Ketersediaan:** Sebuah eksemplar dinyatakan **tersedia untuk dipinjam** jika dan hanya jika `location = 'di_rak'`, `condition_ = 'baik'`, dan `deleted_at IS NULL`. Perubahan status hanya boleh dilakukan melalui `MovementLogger` agar `location`, `condition_`, dan riwayat di `book_movements` selalu sinkron.

### 4.13 Penghapusan Aset Buku & Berita Acara (Audit Dana BOS)

Buku yang dibeli dari Dana BOS/inventaris sekolah tidak boleh dihapus permanen (*hard delete*) dari database. Penyingkiran buku rusak berat, hilang, atau usang kurikulum wajib melalui proses **Berita Acara Penghapusan (`book_write_offs`)**:

1. **Draf Penghapusan:** Petugas memilih eksemplar (`perbaikan`, `hilang`, atau rusak di rak) atau menarik otomatis dari hasil selisih **Stok Opname**. Sistem mengunci status `location` eksemplar menjadi `'usulan_hapus'` dan mencatat pergerakan `usulan_hapus`.

2. **Pengesahan Admin / Kepala Sekolah:** Admin meninjau daftar buku dan total nilai aset rupiah yang akan dihapus, lalu menekan **Setujui & Sahkan**.

3. **Finalisasi Mutasi:** Sistem mengubah `location` eksemplar menjadi `'dihapus'`, mencatat pergerakan `dihapus` pada `book_movements` (tertaut ke `write_off_id`), dan mengunci dokumen agar dapat dicetak sebagai **PDF Berita Acara Penghapusan** dengan kop surat sekolah serta tanda tangan Kepala Sekolah dan Kepala Perpustakaan dari tabel `school_profile`.

4. **Dampak pada Buku Induk & Kartu Stok:** Baris buku tetap tercatat di **Buku Induk Perpustakaan** dengan keterangan nomor Berita Acara Penghapusan, dan mengurangi **Sisa Stok Aktif** pada Kartu Stok Judul.

### 4.14 Aturan Kunjungan & Absensi Pengunjung

1. **Scan Kartu Sekali Sentuh (RFID / Barcode / QR):** Di meja pintu masuk (layar Kiosk `/absen`), siswa cukup menempelkan kartu RFID atau memindai Barcode/QR pada kartunya. Sistem mendeteksi metode pemindaian secara otomatis (`rfid`, `barcode`, atau `qr`) dan langsung mencatat kunjungan tanpa klik tambahan.

2. **Anti-Duplikasi Kunjungan:** Satu anggota yang memindai kartu berkali-kali dalam rentang waktu singkat (default **30 menit**, bisa diatur di pengaturan) hanya dicatat sebagai **1 kali kunjungan** agar statistik tidak menggelembung.

3. **Auto-Visit saat Transaksi Sirkulasi:** Ketika petugas memproses transaksi **Peminjaman** atau **Pengembalian** buku (dengan men-scan kartu RFID/Barcode/QR anggota), sistem otomatis memeriksa apakah anggota tersebut sudah tercatat berkunjung dalam 30 menit terakhir. Jika belum, sistem otomatis membuat catatan kunjungan dengan `purpose = 'pinjam'` atau `'kembali'` dan `method = 'otomatis_transaksi'`.

4. **Kunjungan Rombongan / Kelas Literasi:** Petugas dapat mencatat kunjungan satu kelas sekaligus (memilih `class_name` dan nama guru pendamping), yang otomatis menghasilkan catatan kunjungan untuk seluruh siswa aktif di kelas tersebut (`purpose = 'literasi_kelas'`, `method = 'rombongan'`).

5. **Snapshot Kelas Historis:** Setiap catatan kunjungan menyimpan salinan `class_snapshot` dari kelas anggota saat tanggal kunjungan terjadi, sehingga laporan akreditasi tahun lalu tidak berubah meskipun siswa sudah naik kelas di tahun ajaran baru.

### 4.15 Struktur Organisasi Pengelola Perpustakaan

Untuk memenuhi standar akreditasi perpustakaan sekolah (Komponen Tenaga Perpustakaan & Manajemen) dan transparansi profil publik:

* Tabel `school_structures` menyimpan daftar personel pengelola perpustakaan beserta jabatan strukturalnya (misal: *Penanggung Jawab / Kepala Sekolah*, *Kepala Perpustakaan*, *Koordinator Layanan Teknis & Pengolahan*, *Koordinator Layanan Pemustaka & Sirkulasi*, *Staf Administrasi & TI*), NIP/NUPTK, pendidikan terakhir, nomor sertifikat diklat pustakawan (jika ada), foto profil, serta urutan hierarki (`sort_order`).

* Pejabat utama (`headmaster_name`/`nip` dan `librarian_name`/`nip` di `school_profile`) otomatis disinkronkan dengan baris jabatan `penanggung_jawab` dan `kepala_perpustakaan` pada `school_structures` sehingga tidak perlu input ganda untuk keperluan blok tanda tangan PDF laporan dan halaman Profil Sekolah.

## 5. Desain Database (Single-Tenant & Full UUID)

### 5.1 Diagram relasi (ringkas)

```
school_profile (PK UUID) ─< school_structures (PK UUID: struktur pengelola perpustakaan)
users (admin, petugas, PK UUID) + personal_access_tokens (Sanctum, tokenable_id CHAR(36))

members (PK UUID; memiliki rfid_uid, barcode, qr_token) >─ member_types (PK UUID)
books (PK UUID) >─ categories (PK UUID)
  └─< book_copies (PK UUID) >─ shelves, funding_sources, book_receipt_items
        ├─< book_movements (PK UUID) >─ book_receipts, book_write_offs, loan_items, members, users
        ├─< loan_items (PK UUID) >─ loans (PK UUID) >─ members, users
        ├─< stocktake_items (PK UUID) >─ stocktakes (PK UUID)
        └─< book_write_off_items (PK UUID) >─ book_write_offs (PK UUID)
fines (PK UUID) >─ loan_items, members
reservations (PK UUID) >─ members, books
procurement_requests (PK UUID) ─< procurement_request_items (PK UUID)
book_receipts (PK UUID) ─< book_receipt_items (PK UUID)
holidays, library_hours, library_settings, member_sanctions, visits, import_logs, activity_logs (semua PK UUID)

```

### 5.2 Skema tabel (SQL generik dengan Primary Key & Foreign Key `CHAR(36)` UUID)

```
-- 0. Identitas Resmi Sekolah & Struktur Pengelola Perpustakaan
CREATE TABLE school_profile (
  id                 CHAR(36) PRIMARY KEY,
  npsn               VARCHAR(20),                   -- Nomor Pokok Sekolah Nasional
  name               VARCHAR(150) NOT NULL,         -- nama sekolah, mis. "SMP Negeri 1 Cirebon"
  level              ENUM('SD','SMP','SMA','SMK','Madrasah','Umum') NOT NULL,
  address            TEXT,
  village            VARCHAR(100),                  -- kelurahan/desa
  district           VARCHAR(100),                  -- kecamatan
  city               VARCHAR(100),                  -- kabupaten/kota (untuk tempat & tanggal TTD surat)
  province           VARCHAR(100),
  postal_code        VARCHAR(10),
  phone              VARCHAR(25),
  email              VARCHAR(150),
  website            VARCHAR(150),
  logo_url           VARCHAR(255),                  -- path/URL logo sekolah (header, kartu, kop laporan)
  kabupaten_logo_url VARCHAR(255) NULL,             -- opsional: logo Pemda/Kemenag untuk kop surat resmi
  headmaster_name    VARCHAR(100),                  -- nama Kepala Sekolah (otomatis di TTD Buku Induk, BA, & Piagam)
  headmaster_nip     VARCHAR(30),                   -- NIP Kepala Sekolah
  librarian_name     VARCHAR(100),                  -- nama Kepala Perpustakaan (otomatis di TTD laporan)
  librarian_nip      VARCHAR(30),                   -- NIP Kepala Perpustakaan
  kiosk_pin          VARCHAR(10) DEFAULT '1234',    -- PIN akses layar Kiosk absensi mandiri (/absen)
  updated_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Struktur Organisasi Pengelola Perpustakaan (untuk Halaman Profil Publik & Akreditasi)
CREATE TABLE school_structures (
  id                 CHAR(36) PRIMARY KEY,
  school_profile_id  CHAR(36) NOT NULL REFERENCES school_profile(id),
  position_role      ENUM('penanggung_jawab','kepala_perpustakaan','layanan_teknis','layanan_pemustaka','ti_sirkulasi','staf') NOT NULL,
  position_title     VARCHAR(100) NOT NULL,         -- label jabatan tampil, mis. "Kepala Perpustakaan", "Koordinator Layanan Teknis"
  person_name        VARCHAR(100) NOT NULL,
  nip                VARCHAR(30) NULL,              -- NIP / NUPTK / NIK
  education          VARCHAR(80) NULL,              -- mis. "S1 Ilmu Perpustakaan"
  certification_no   VARCHAR(80) NULL,              -- nomor sertifikat diklat kepala perpustakaan (opsional, poin akreditasi)
  photo_url          VARCHAR(255) NULL,
  sort_order         SMALLINT NOT NULL DEFAULT 1,   -- urutan tampil hierarki bagan/tabel struktur
  is_active          BOOLEAN DEFAULT TRUE,
  created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1. Pengguna sistem (Admin Sekolah & Petugas) + Token API Sanctum
CREATE TABLE users (
  id            CHAR(36) PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  is_active     BOOLEAN DEFAULT TRUE,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel bawaan Laravel Sanctum (disesuaikan ke UUID dengan $table->uuidMorphs('tokenable'))
CREATE TABLE personal_access_tokens (
  id             BIGINT PRIMARY KEY AUTO_INCREMENT,
  tokenable_type VARCHAR(255) NOT NULL,
  tokenable_id   CHAR(36) NOT NULL,                 -- merujuk ke users.id (UUID)
  name           VARCHAR(255) NOT NULL,             -- mis. "Scanner HP Petugas 1"
  token          VARCHAR(64) UNIQUE NOT NULL,
  abilities      TEXT,
  last_used_at   TIMESTAMP NULL,
  expires_at     TIMESTAMP NULL,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  INDEX idx_pat_tokenable (tokenable_type, tokenable_id)
);

-- 2. Jenis anggota beserta aturan pinjamnya
CREATE TABLE member_types (
  id                CHAR(36) PRIMARY KEY,
  name              VARCHAR(50) NOT NULL,
  max_loans         INT NOT NULL,
  loan_days         INT NOT NULL,
  max_renewals      INT NOT NULL DEFAULT 1,
  fine_per_day      DECIMAL(10,2) NOT NULL,
  membership_months INT NOT NULL DEFAULT 12
);

-- 3. Anggota (Data Master Siswa/Guru/Rombel dengan dukungan RFID, Barcode, dan QR Code)
CREATE TABLE members (
  id              CHAR(36) PRIMARY KEY,
  member_code     VARCHAR(30) UNIQUE NOT NULL,   -- nomor kartu anggota / NIS / NIP
  rfid_uid        VARCHAR(50) UNIQUE NULL,       -- UID chip kartu RFID/Mifare (opsional, diisi saat tap kartu)
  barcode         VARCHAR(40) UNIQUE NOT NULL,   -- nilai barcode Code128 tercetak di kartu (default = member_code)
  qr_token        VARCHAR(40) UNIQUE NOT NULL,   -- token acak untuk QR code di kartu anggota
  member_type_id  CHAR(36) NOT NULL REFERENCES member_types(id),
  name            VARCHAR(100) NOT NULL,
  id_number       VARCHAR(30),                   -- NISN / NIK / NIP
  email           VARCHAR(150),
  phone           VARCHAR(20),                   -- nomor WA siswa/orang tua untuk notifikasi
  address         TEXT,
  photo_url       VARCHAR(255),
  joined_at       DATE NOT NULL,
  expired_at      DATE NOT NULL,
  status          ENUM('aktif','nonaktif','suspend') DEFAULT 'aktif',
  suspended_until DATE,                          -- akhir masa suspend (sanksi bertahap)
  is_group        BOOLEAN DEFAULT FALSE,         -- TRUE untuk peminjaman massal (kelas/kelompok)
  contact_person  VARCHAR(100),                  -- penanggung jawab kelompok (mis. wali kelas)
  class_name      VARCHAR(50),                   -- kelas/jurusan/prodi
  academic_year   VARCHAR(9),                    -- tahun ajaran, contoh 2026/2027
  deleted_at      TIMESTAMP NULL,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Master Katalog (Kategori, Rak, Sumber Dana, Buku & SIBI)
CREATE TABLE categories (
  id           CHAR(36) PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  is_reference BOOLEAN DEFAULT FALSE            -- referensi: tidak boleh dipinjam
);

CREATE TABLE shelves (
  id          CHAR(36) PRIMARY KEY,
  code        VARCHAR(30) UNIQUE NOT NULL,       -- contoh: R-A1
  name        VARCHAR(100),                      -- contoh: Rak Paket Kelas VII
  room        VARCHAR(100),                      -- ruangan/lantai
  note        VARCHAR(255),
  is_active   BOOLEAN DEFAULT TRUE
);

CREATE TABLE funding_sources (
  id          CHAR(36) PRIMARY KEY,
  name        VARCHAR(100) UNIQUE NOT NULL,      -- contoh: BOS Reguler, BOS Kinerja, Komite, Hibah
  is_active   BOOLEAN DEFAULT TRUE
);

CREATE TABLE books (
  id              CHAR(36) PRIMARY KEY,
  isbn            VARCHAR(20),
  title           VARCHAR(255) NOT NULL,
  edition         VARCHAR(50),                     -- contoh: "Edisi Revisi"
  author          TEXT,                            -- TEXT agar menampung banyak penulis (buku pemerintah)
  publisher       VARCHAR(150),
  year            INT,                             -- tahun terbit/edisi, contoh: 2023
  category_id     CHAR(36) NULL REFERENCES categories(id),
  education_level VARCHAR(50),                     -- jenjang/kelas (mis. "SD/MI Kelas IV", "SMP Kelas VII")
  format          ENUM('cetak','pdf','audio','campuran') DEFAULT 'cetak',
  file_url        VARCHAR(255),                    -- tautan/path PDF atau audio untuk buku digital (SIBI)
  price           DECIMAL(12,2),                   -- harga katalog / HET (Harga Eceran Tertinggi)
  description     TEXT,
  cover_url       VARCHAR(255),                    -- URL atau path gambar sampul buku
  deleted_at      TIMESTAMP NULL
);

-- 5. Usulan Pengadaan, Permintaan Pembelian & Penerimaan Buku BOS
CREATE TABLE purchase_requests (
  id             CHAR(36) PRIMARY KEY,
  requester_name VARCHAR(100),                   -- nama guru/siswa pengusul (dicatat petugas)
  member_id      CHAR(36) NULL REFERENCES members(id),
  title          VARCHAR(255) NOT NULL,
  author         TEXT,
  publisher      VARCHAR(150),
  isbn           VARCHAR(20),
  reason         VARCHAR(255),
  status         ENUM('baru','dipertimbangkan','disetujui','dibeli','ditolak') DEFAULT 'baru',
  processed_by   CHAR(36) REFERENCES users(id),
  note           VARCHAR(255),
  book_id        CHAR(36) REFERENCES books(id),
  requested_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE procurement_requests (
  id            CHAR(36) PRIMARY KEY,
  number        VARCHAR(30) UNIQUE NOT NULL,       -- contoh: PB-2026-001
  title         VARCHAR(200) NOT NULL,             -- keperluan: "Pengadaan Buku Paket BOS Kelas VII"
  target_group  VARCHAR(100),                      -- peruntukan: kelas VII, perpustakaan umum, dll
  needed_by     DATE,
  requested_by  CHAR(36) NOT NULL REFERENCES users(id),
  status        ENUM('draft','diajukan','disetujui','ditolak','dibatalkan','ditutup') DEFAULT 'draft',
  approved_by   CHAR(36) REFERENCES users(id),
  approved_at   TIMESTAMP NULL,
  closed_reason VARCHAR(255),
  note          TEXT,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE procurement_request_items (
  id            CHAR(36) PRIMARY KEY,
  request_id    CHAR(36) NOT NULL REFERENCES procurement_requests(id),
  book_id       CHAR(36) REFERENCES books(id),
  title         VARCHAR(255) NOT NULL,
  isbn          VARCHAR(20),
  publisher     VARCHAR(150),
  qty_requested INT NOT NULL CHECK (qty_requested > 0),
  est_price     DECIMAL(12,2),
  suggestion_id CHAR(36) REFERENCES purchase_requests(id)
);

CREATE TABLE book_receipts (
  id                CHAR(36) PRIMARY KEY,
  receipt_number    VARCHAR(40) UNIQUE NOT NULL,   -- contoh: RCV-2026-001 (untuk Buku Induk & Kartu Stok)
  received_at       DATE NOT NULL,
  source            ENUM('pembelian','hibah','donasi','lainnya') DEFAULT 'pembelian',
  supplier          VARCHAR(150),                  -- penyedia SIPLah / toko buku
  invoice_no        VARCHAR(60),                   -- nomor nota / BAST SIPLah
  purchased_at      DATE NULL,
  funding_source_id CHAR(36) NULL REFERENCES funding_sources(id),
  donor_name        VARCHAR(150) NULL,
  received_by       CHAR(36) NOT NULL REFERENCES users(id),
  note              VARCHAR(255),
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE book_receipt_items (
  id               CHAR(36) PRIMARY KEY,
  receipt_id       CHAR(36) NOT NULL REFERENCES book_receipts(id),
  book_id          CHAR(36) NOT NULL REFERENCES books(id),
  request_item_id  CHAR(36) REFERENCES procurement_request_items(id),
  qty_good         INT NOT NULL DEFAULT 0,
  qty_damaged      INT NOT NULL DEFAULT 0,
  unit_price       DECIMAL(12,2),
  shelf_id         CHAR(36) REFERENCES shelves(id)
);

-- 6. Eksemplar fisik & Nomor Induk Buku
CREATE TABLE book_copies (
  id                CHAR(36) PRIMARY KEY,
  book_id           CHAR(36) NOT NULL REFERENCES books(id),
  inventory_number  VARCHAR(50) NULL,              -- Nomor Induk Perpustakaan (mis. 0001/INV/2026)
  barcode           VARCHAR(40) UNIQUE NOT NULL,   -- isi barcode Code128, contoh: BK-000123-01
  qr_token          VARCHAR(40) UNIQUE NOT NULL,   -- token acak untuk QR code
  deleted_at        TIMESTAMP NULL,
  label_printed_at  TIMESTAMP NULL,
  acquisition_type  ENUM('pembelian','hibah','donasi','tukar','lainnya') NOT NULL DEFAULT 'pembelian',
  received_at       DATE NOT NULL,
  purchase_year     SMALLINT NULL,
  purchase_price    DECIMAL(12,2) NULL,
  funding_source_id CHAR(36) NULL REFERENCES funding_sources(id),
  donor_name        VARCHAR(150) NULL,
  receipt_item_id   CHAR(36) NULL REFERENCES book_receipt_items(id),
  shelf_id          CHAR(36) REFERENCES shelves(id),
  location          ENUM('di_rak','dipinjam','ditahan','perbaikan','hilang','usulan_hapus','dihapus') DEFAULT 'di_rak',
  condition_        ENUM('baik','rusak','hilang') DEFAULT 'baik'
);

-- 7. Berita Acara Penghapusan Aset Buku (Audit BOS)
CREATE TABLE book_write_offs (
  id              CHAR(36) PRIMARY KEY,
  document_number VARCHAR(50) UNIQUE NOT NULL,     -- contoh: BA-HPS/2026/001
  write_off_date  DATE NOT NULL,
  reason_category ENUM('rusak_berat','hilang','usang_kurikulum','bencana','lainnya') NOT NULL,
  description     TEXT NOT NULL,                   -- dasar pertimbangan / kronologi penghapusan
  status          ENUM('draft','disetujui','dibatalkan') DEFAULT 'draft',
  total_copies    INT DEFAULT 0,
  total_value     DECIMAL(14,2) DEFAULT 0,         -- akumulasi nilai aset buku yang dihapus
  created_by      CHAR(36) NOT NULL REFERENCES users(id),
  approved_by     CHAR(36) NULL REFERENCES users(id),
  approved_at     TIMESTAMP NULL,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE book_write_off_items (
  id             CHAR(36) PRIMARY KEY,
  write_off_id   CHAR(36) NOT NULL REFERENCES book_write_offs(id),
  copy_id        CHAR(36) NOT NULL REFERENCES book_copies(id),
  condition_note VARCHAR(255),
  book_value     DECIMAL(12,2) DEFAULT 0,          -- snapshot nilai perolehan buku saat dihapus
  UNIQUE KEY uq_writeoff_copy (write_off_id, copy_id)
);

-- 8. Transaksi Peminjaman & Denda
CREATE TABLE loans (
  id          CHAR(36) PRIMARY KEY,
  member_id   CHAR(36) NOT NULL REFERENCES members(id),
  user_id     CHAR(36) NOT NULL REFERENCES users(id),
  loan_type   ENUM('reguler','paket_tahunan') DEFAULT 'reguler',
  loan_date   DATE NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE loan_items (
  id                CHAR(36) PRIMARY KEY,
  loan_id           CHAR(36) NOT NULL REFERENCES loans(id),
  copy_id           CHAR(36) NOT NULL REFERENCES book_copies(id),
  due_date          DATE NOT NULL,
  due_date_original DATE NOT NULL,
  adjust_note       VARCHAR(255),
  renew_count       INT DEFAULT 0,
  returned_at       DATE,
  return_status     ENUM('dipinjam','kembali','hilang','rusak') DEFAULT 'dipinjam'
);

CREATE TABLE fines (
  id            CHAR(36) PRIMARY KEY,
  loan_item_id  CHAR(36) NOT NULL REFERENCES loan_items(id),
  member_id     CHAR(36) NOT NULL REFERENCES members(id),
  late_days     INT DEFAULT 0,
  rate_applied  DECIMAL(10,2),
  admin_fee     DECIMAL(10,2) DEFAULT 0,
  due_date_ref  DATE,
  amount        DECIMAL(12,2) NOT NULL,
  reason        ENUM('terlambat','hilang','rusak') NOT NULL,
  status        ENUM('belum_bayar','lunas','dibebaskan') DEFAULT 'belum_bayar',
  paid_at       TIMESTAMP NULL,
  note          VARCHAR(255)
);

-- 9. Kartu pergerakan buku: riwayat setiap perpindahan eksemplar (ledger, append-only)
CREATE TABLE book_movements (
  id            CHAR(36) PRIMARY KEY,
  copy_id       CHAR(36) NOT NULL REFERENCES book_copies(id),
  moved_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  movement_type ENUM('masuk','pinjam','kembali','tahan_reservasi','pindah_rak',
                     'perbaikan','selesai_perbaikan','hilang','ditemukan',
                     'diganti_baru','usulan_hapus','batal_hapus','dihapus') NOT NULL,
  from_shelf_id CHAR(36) REFERENCES shelves(id),
  to_shelf_id   CHAR(36) REFERENCES shelves(id),
  member_id     CHAR(36) REFERENCES members(id),
  loan_item_id  CHAR(36) REFERENCES loan_items(id),
  receipt_id    CHAR(36) NULL REFERENCES book_receipts(id),       -- tautan ke bukti penerimaan BOS
  write_off_id  CHAR(36) NULL REFERENCES book_write_offs(id),     -- tautan ke Berita Acara Penghapusan
  user_id       CHAR(36) NOT NULL REFERENCES users(id),
  note          VARCHAR(255)
);

-- 10. Reservasi
CREATE TABLE reservations (
  id           CHAR(36) PRIMARY KEY,
  member_id    CHAR(36) NOT NULL REFERENCES members(id),
  book_id      CHAR(36) NOT NULL REFERENCES books(id),
  reserved_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  hold_until   DATE,
  status       ENUM('antre','siap_diambil','selesai','hangus','dibatalkan') DEFAULT 'antre'
);

-- 11. Stok Opname (Audit Fisik Koleksi)
CREATE TABLE stocktakes (
  id           CHAR(36) PRIMARY KEY,
  title        VARCHAR(150) NOT NULL,
  shelf_id     CHAR(36) NULL REFERENCES shelves(id),
  status       ENUM('berjalan','selesai','dibatalkan') DEFAULT 'berjalan',
  started_by   CHAR(36) NOT NULL REFERENCES users(id),
  started_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  finished_by  CHAR(36) NULL REFERENCES users(id),
  finished_at  TIMESTAMP NULL,
  note         TEXT
);

CREATE TABLE stocktake_items (
  id                CHAR(36) PRIMARY KEY,
  stocktake_id      CHAR(36) NOT NULL REFERENCES stocktakes(id),
  copy_id           CHAR(36) NOT NULL REFERENCES book_copies(id),
  expected_shelf_id CHAR(36) REFERENCES shelves(id),
  scanned_shelf_id  CHAR(36) REFERENCES shelves(id),
  scan_status       ENUM('sesuai','salah_rak','tidak_ditemukan','ditemukan_kembali') NOT NULL,
  scanned_by        CHAR(36) REFERENCES users(id),
  scanned_at        TIMESTAMP NULL,
  UNIQUE KEY uq_stocktake_copy (stocktake_id, copy_id)
);

-- 12. Hari Libur, Jam Operasional & Pengaturan Umum
CREATE TABLE holidays (
  id         CHAR(36) PRIMARY KEY,
  date       DATE NOT NULL UNIQUE,
  name       VARCHAR(150) NOT NULL,
  type       ENUM('nasional','cuti_bersama','perpustakaan') DEFAULT 'nasional',
  source     ENUM('impor','manual') DEFAULT 'manual'
);

CREATE TABLE library_hours (
  id          CHAR(36) PRIMARY KEY,
  weekday     TINYINT NOT NULL UNIQUE,           -- 0 = Minggu ... 6 = Sabtu
  is_closed   BOOLEAN DEFAULT FALSE,
  open_time   TIME,
  close_time  TIME
);

CREATE TABLE library_settings (
  id          CHAR(36) PRIMARY KEY,
  key_name    VARCHAR(50) NOT NULL UNIQUE,
  value       VARCHAR(255) NOT NULL,
  type        ENUM('string','int','boolean','decimal') DEFAULT 'string',
  description VARCHAR(255)
);

-- 13. Sanksi, Kunjungan, Impor & Audit Log
CREATE TABLE member_sanctions (
  id             CHAR(36) PRIMARY KEY,
  member_id      CHAR(36) NOT NULL REFERENCES members(id),
  type           ENUM('peringatan','suspend') NOT NULL,
  reason         VARCHAR(255) NOT NULL,
  start_date     DATE NOT NULL,
  end_date       DATE,
  auto_generated BOOLEAN DEFAULT TRUE,
  status         ENUM('aktif','berakhir','dicabut') DEFAULT 'aktif',
  created_by     CHAR(36) REFERENCES users(id),
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE visits (
  id             CHAR(36) PRIMARY KEY,
  member_id      CHAR(36) NULL REFERENCES members(id),     -- NULL jika tamu luar
  visitor_name   VARCHAR(100),                           -- diisi jika tamu luar (pengawas/orang tua)
  institution    VARCHAR(100),                           -- asal instansi tamu (mis. "Pengawas Dinas")
  class_snapshot VARCHAR(50),                            -- salinan kelas saat berkunjung (untuk laporan akreditasi historis)
  companion_name VARCHAR(100),                           -- nama guru pendamping (jika kunjungan rombongan kelas)
  visited_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  purpose        ENUM('baca','pinjam','kembali','literasi_kelas','lainnya') DEFAULT 'baca',
  method         ENUM('rfid','barcode','qr','kiosk','rombongan','otomatis_transaksi','manual') DEFAULT 'rfid'
);

CREATE TABLE import_logs (
  id            CHAR(36) PRIMARY KEY,
  type          ENUM('anggota','buku','sibi','libur','kenaikan_kelas') NOT NULL,
  file_name     VARCHAR(255),
  total_rows    INT,
  success_rows  INT,
  failed_rows   INT,
  error_detail  TEXT,
  user_id       CHAR(36) REFERENCES users(id),
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE activity_logs (
  id         CHAR(36) PRIMARY KEY,
  user_id    CHAR(36) REFERENCES users(id),
  action     VARCHAR(100) NOT NULL,
  detail     TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

```

### 5.3 Indeks yang disarankan

* `school_structures(school_profile_id, sort_order)`

* `members(member_code)`, `members(rfid_uid)`, `members(barcode)`, `members(qr_token)`, `members(name)`, `members(class_name)`

* `books(title)`, `books(isbn)`, `books(education_level)`, `books(format)`

* `book_copies(barcode)`, `book_copies(qr_token)`, `book_copies(book_id, location, condition_)`, `book_copies(shelf_id)`

* `book_movements(copy_id, moved_at)`, `book_movements(receipt_id)`, `book_movements(write_off_id)`

* `loan_items(due_date, return_status)`

* `reservations(book_id, status, reserved_at)`

* `holidays(date)`

* `visits(visited_at)`, `visits(member_id, visited_at)`, `visits(class_snapshot)`

* `fines(member_id, status)`

* Semua query data utama menambahkan syarat `deleted_at IS NULL` (soft delete).

## 6. Alur Proses

### 6.1 Identitas Sekolah, Struktur Pengelola & Autentikasi (Web Breeze + API Sanctum)

1. **Setup Awal Sekolah:** Saat pertama kali dipasang (*installer/seeder*), Admin mengisi profil sekolah di tabel `school_profile` (NPSN, Nama Sekolah, Jenjang, Alamat, Kota, Upload Logo Sekolah, Nama & NIP Kepala Sekolah, Nama & NIP Kepala Perpustakaan, serta `kiosk_pin`) dan melengkapi susunan pengurus di tabel `school_structures` (Penanggung Jawab, Kepala Perpustakaan, Layanan Teknis, Layanan Pemustaka, Staf/TI). Data ini otomatis tampil pada:

   * *Header* aplikasi Web, Halaman Katalog OPAC, Halaman Profil & Struktur Perpustakaan, dan Layar Kiosk Absensi.

   * Desain **Kartu Anggota** (logo dan nama sekolah).

   * Kop surat dan blok tanda tangan resmi pada **Buku Induk Perpustakaan**, **Berita Acara Penghapusan BOS**, **Bukti Pinjam**, dan **Piagam Duta Baca**.

2. **Autentikasi Web (Laravel Breeze):** Admin dan Petugas login melalui `/login` menggunakan Email & Password untuk mengakses dashboard dan operasional web.

3. **Autentikasi API (Laravel Sanctum):** Untuk aplikasi pendamping (seperti aplikasi mobile *scanner* stok opname/sirkulasi atau integrasi website utama sekolah), klien melakukan `POST /api/v1/auth/login` untuk memperoleh *Bearer Token* (`personal_access_tokens`).

### 6.2 Peminjaman & Pengembalian (Multi-Scan Kartu RFID / Barcode / QR)

1. **Identifikasi Anggota Sekali Scan:** Di layar Transaksi Peminjaman, kursor otomatis fokus pada kolom **Scan Kartu Anggota**. Petugas atau siswa cukup menempelkan kartu ke reader **RFID**, atau men-scan **Barcode** / **QR Code** pada kartu. `MemberLookupService` otomatis mengenali anggota beserta jenis inputnya (`rfid_uid`, `barcode`, atau `qr_token`).

2. Sistem cek status anggota, masa berlaku, denda tertunggak, dan sisa kuota.

3. Petugas scan barcode/QR eksemplar buku (bisa beruntun) dan pilih mode **Reguler** atau **Paket Tahun Ajaran**.

4. Sistem validasi tiap eksemplar (`location = 'di_rak'`, `condition_ = 'baik'`, bukan referensi, tidak ditahan).

5. Melalui `MovementLogger`, `location` eksemplar diubah menjadi `dipinjam` dan tercatat di `book_movements`.

6. **Auto-Visit:** Sistem mengecek apakah anggota sudah memiliki catatan kunjungan hari itu dalam 30 menit terakhir; jika belum, otomatis mencatat kunjungan (`method = 'otomatis_transaksi'`).

7. **Pengembalian:** Petugas cukup men-scan barcode/QR eksemplar buku (tanpa perlu scan kartu anggota), sistem menemukan pinjaman aktif, menghitung keterlambatan dan denda snapshot (serta memicu *auto-visit* peminjam jika belum tercatat). Jika ada antrean reservasi, `location` menjadi `ditahan`; jika tidak, kembali ke `di_rak`.

### 6.3 Kartu Pergerakan Buku & Kartu Stok Judul

Setiap kejadian pada eksemplar otomatis menambah satu baris *append-only* di `book_movements`:

| Kejadian | `movement_type` | Perubahan `location` | Keterangan & Dokumen Tertaut | 
| ----- | ----- | ----- | ----- | 
| Buku masuk (BOS / Hibah) | `masuk` | `di_rak` | Tautkan `receipt_id`, isi `to_shelf_id` & sumber dana di `note` | 
| Dipinjam | `pinjam` | `dipinjam` | Isi `member_id`, `loan_item_id` | 
| Dikembalikan (baik) | `kembali` | `di_rak` | Isi `to_shelf_id` | 
| Ditahan untuk reservasi | `tahan_reservasi` | `ditahan` | Isi `member_id` pemesan | 
| Dipindah rak | `pindah_rak` | `di_rak` | Isi `from_shelf_id` dan `to_shelf_id` | 
| Perbaikan / selesai | `perbaikan` / `selesai_perbaikan` | `perbaikan` / `di_rak` | Ubah `condition_` menjadi `rusak` / `baik` | 
| Hilang / ditemukan | `hilang` / `ditemukan` | `hilang` / `di_rak` | Ubah `condition_` menjadi `hilang` / `baik` | 
| Hilang diganti buku baru | `diganti_baru` | `dihapus` | Isi `member_id` & barcode eksemplar pengganti | 
| Masuk Draf Penghapusan | `usulan_hapus` | `usulan_hapus` | Tautkan `write_off_id` (status draft) | 
| Batal dari Draf Hapus | `batal_hapus` | Kembali ke lokasi asal | Tautkan `write_off_id` | 
| Resmi Dihapus (BA Disahkan) | `dihapus` | `dihapus` | Tautkan `write_off_id` (status disetujui) | 

Dari `book_movements` dan `book_copies`, sistem juga menyajikan **Kartu Stok Judul** (mutasi Masuk dari penerimaan BOS vs Keluar dari Berita Acara Penghapusan = Sisa Stok Aktif) untuk keperluan audit aset.

### 6.4 Katalog Publik OPAC (Tanpa Login) & QR Code

* **Katalog OPAC Publik (`/katalog`):**

  * Menampilkan logo, nama sekolah, dan struktur organisasi pengelola dari `school_profile` & `school_structures`, pencarian katalog, lokasi rak, dan **jumlah stok tersedia** tanpa wajib login.

  * Buku digital/audio SIBI dapat langsung dibaca/diputar via `file_url`.

  * **Privasi Aman:** Data pribadi peminjam, harga beli BOS, dan catatan audit disembunyikan sepenuhnya.

* **Scan QR Eksemplar (`/c/{qr_token}`) & Kartu Anggota (`/m/{qr_token}`):**

  * **Tampilan Kondisional:** Jika diakses pengunjung umum (tanpa login), hanya tampil informasi publik buku/status keanggotaan. Jika diakses oleh **Petugas/Admin yang sedang login** di browser HP, otomatis muncul identitas peminjam saat ini, riwayat pergerakan, dan tombol aksi cepat (pinjam/kembali/pindah rak).

### 6.5 Stok Opname & Penghapusan Aset BOS

1. Petugas membuat sesi stok opname (`stocktakes`) per rak atau seluruh ruangan, lalu memindai buku secara bertahap (via Web maupun aplikasi scanner yang memanggil REST API Sanctum).

2. Setelah sesi difinalisasi, untuk eksemplar yang berstatus `tidak_ditemukan` (hilang) atau `rusak`, petugas dapat menekan satu tombol **"Buat Draf Berita Acara Penghapusan dari Hasil Opname"**.

3. Admin memeriksa draf `book_write_offs`, memverifikasi total nilai rupiah aset BOS yang dihapus, dan mengesahkan dokumen untuk mencetak PDF Berita Acara Penghapusan lengkap dengan kop surat sekolah dan TTD Kepala Sekolah.

### 6.6 Kunjungan Mandiri (Kiosk RFID/Barcode/QR), Rombongan Kelas, Impor SIBI, & Kenaikan Kelas

* **Mode Kiosk Mandiri (`/absen`):**

  * Layar khusus di pintu masuk perpustakaan yang dibuka dengan memasukkan `kiosk_pin` dari `school_profile` (tanpa menggunakan akun login admin/petugas sehingga aman dari penyalahgunaan oleh siswa).

  * Siswa cukup menempelkan kartu **RFID** pada reader USB/NFC, atau memindai **Barcode** / **QR Code** pada kartunya. Sistem mendeteksi jenis kartu secara otomatis (`rfid`, `barcode`, atau `qr`), menyimpan `class_snapshot` saat itu, menampilkan ucapan selamat datang beserta logo sekolah, notifikasi jika masa kartu habis/sedang suspend, dan mereset fokus kursor secara otomatis.

* **Kunjungan Rombongan / Kelas Literasi:**

  * Ketika satu kelas masuk bersama guru mata pelajaran untuk jam literasi, petugas memilih `class_name` dan mengisi nama guru pendamping (`companion_name`). Sistem otomatis membuat catatan kunjungan untuk seluruh siswa aktif di kelas tersebut sekaligus.

* **Papan Peringkat & Piagam Duta Baca:**

  * Dashboard menampilkan **Top 10 Siswa & Kelas Teraktif Berkunjung** per bulan/semester, dilengkapi tombol cetak **Piagam Penghargaan Duta Baca (PDF)** dengan logo sekolah dan tanda tangan Kepala Sekolah.

* **Impor Katalog SIBI (Excel/JSON Paket Kurikulum Merdeka):**

  * Petugas dapat mengimpor daftar buku pemerintah (SIBI) dari template bawaan sehingga judul, ISBN, multi-penulis, penerbit, edisi, jenjang, sampul (`cover_url`), dan tautan PDF/audio terisi otomatis tanpa mengetik dari nol.

* **Kenaikan Kelas:**

  * Naikkan tingkat kelas seluruh siswa sekaligus di akhir tahun ajaran; sistem otomatis memblokir penonaktifan siswa lulus jika masih memiliki tunggakan buku paket atau denda.

## 7. Job Otomatis Harian

| Job | Fungsi | 
| ----- | ----- | 
| Pengingat jatuh tempo | Kirim notifikasi (WhatsApp/email) H-1 sebelum jatuh tempo | 
| Penanda terlambat | Tandai pinjaman yang lewat jatuh tempo | 
| Hanguskan reservasi | Batalkan reservasi siap-ambil yang melewati batas | 
| Keanggotaan kedaluwarsa | Ubah status anggota yang masa berlakunya habis | 
| Backup database | Cadangan harian otomatis, disimpan di lokasi terpisah, dan uji pemulihan berkala | 
| Hitung & akhiri sanksi | Hitung kejadian keterlambatan per anggota, buat/akhiri suspend otomatis | 

## 8. Daftar Halaman / Layar

**Admin & Petugas (`/admin/...`)**

* Login (`/login` — Laravel Breeze)

* Dashboard (sirkulasi hari ini, jatuh tempo, terlambat, denda, progres pengadaan BOS, **Top 10 Pengunjung Teraktif**)

* **Profil, Identitas Sekolah & Struktur Organisasi** (khusus Admin: nama sekolah, NPSN, jenjang, alamat, kota, upload logo sekolah & logo Pemda, nama & NIP Kepala Sekolah, nama & NIP Kepala Perpustakaan, **kelola susunan struktur organisasi pengelola perpustakaan**, atur PIN Kiosk)

* Anggota: daftar, tambah/ubah, **registrasi tap UID kartu RFID**, impor Excel, kenaikan kelas, cetak kartu (Barcode + QR + Logo Sekolah)

* Katalog Buku: daftar, impor template SIBI, tambah/ubah, kelola eksemplar & nomor induk, cetak label thermal

* Penerimaan Buku Masuk & Permintaan Pembelian: catat nota/BAST SIPLah, sumber dana BOS, auto-generate eksemplar & kartu pergerakan

* Stok Opname: sesi scan per rak, pratinjau selisih, finalisasi

* Berita Acara Penghapusan: buat draf dari buku rusak/hasil opname, persetujuan Admin, cetak PDF BA Penghapusan

* Transaksi: peminjaman reguler (tap RFID / scan Barcode / QR kartu), **peminjaman paket tahun ajaran per kelas**, pengembalian, perpanjangan

* Kunjungan: rekap kunjungan harian, input kunjungan rombongan kelas literasi, input tamu luar, cetak Piagam Duta Baca

* Reservasi, Denda, Sanksi, Hari Libur, Jam Operasional

* Laporan (termasuk **Buku Induk Perpustakaan**, **Kartu Stok Judul**, & **Statistik Kunjungan Akreditasi**)

* Pengaturan Aturan, Manajemen Staf Petugas, & Manajemen Token API Sanctum (khusus Admin)

**Publik / Tanpa Login Admin**

* Katalog OPAC Publik Sekolah (`/katalog`), Profil & Struktur Pengelola Perpustakaan, serta Hasil Scan QR (`/c/{qr_token}`, `/m/{qr_token}`)

* Layar Kiosk Absen Kunjungan Mandiri (`/absen` — dibuka dengan PIN Kiosk, mendukung tap RFID, scan Barcode, & scan QR)

## 9. Laporan & Dokumen Cetak Standar Sekolah

Semua laporan PDF otomatis memuat **Kop Surat Sekolah (Logo + Nama Sekolah + NPSN + Alamat)** dan **Blok Tanda Tangan Kepala Sekolah & Kepala Perpustakaan** dari `school_profile`:

1. **Buku Induk Perpustakaan (Standar Dinas/BOS):** Nomor Induk, Tanggal Terima, Judul, Pengarang, Penerbit, Tahun, Asal/Sumber Dana BOS, Harga Satuan, Kondisi, dan Keterangan Penghapusan.

2. **Berita Acara Penghapusan Barang/Buku (PDF):** Nomor BA, dasar pertimbangan, rincian eksemplar & nilai aset dihapus, blok TTD resmi.

3. **Kartu Stok Judul & Kartu Pergerakan Eksemplar:** Mutasi masuk (BOS) vs keluar (penghapusan) dan sisa stok aktif.

4. **Rekap Koleksi per Sumber Dana & Tahun Beli:** Akumulasi nilai aset per sumber dana (BOS Reguler, BOS Kinerja, Komite, Hibah).

5. **Laporan Sirkulasi & Surat Keterangan Bebas Pustaka:** Peminjaman harian/bulanan, peminjaman paket per kelas, dan surat bebas pustaka siswa menjelang kelulusan.

6. **Laporan Kunjungan & Akreditasi:** Statistik pengunjung harian/bulanan, jam ramai, grafik kunjungan per jenjang/kelas (`class_snapshot`), rekap kegiatan literasi kelas, daftar tenaga pengelola (`school_structures`), serta cetak **Piagam Duta Baca / Pengunjung Teraktif**.

7. **Daftar Keterlambatan, Denda, dan Sanksi.**

Format ekspor: PDF dan Excel.

## 10. Rancangan REST API (Laravel Sanctum)

Semua endpoint `/api/v1/...` (kecuali publik & login) dilindungi middleware `auth:sanctum` dengan pengembalian format JSON standar (`{ success, message, data }`) dan parameter ID berbasis **UUID**:

| Grup | Metode & Endpoint | Akses | Fungsi | 
| ----- | ----- | ----- | ----- | 
| Publik | `GET /api/v1/school-profile` | Publik | Ambil nama, logo, alamat, jam buka, dan struktur organisasi pengelola perpustakaan (`school_structures`) | 
| Publik | `GET /api/v1/public/catalog` | Publik | Pencarian katalog buku & stok tersedia tanpa login | 
| Publik | `GET /api/v1/public/scan/{code}` | Publik | Info publik buku/anggota dari QR token | 
| Kiosk | `POST /api/v1/kiosk/verify-pin` | Publik | Verifikasi `kiosk_pin` untuk membuka sesi layar Kiosk | 
| Kiosk | `POST /api/v1/kiosk/visit` | Kiosk PIN | Catat kunjungan mandiri saat kartu di-tap/scan (menerima `rfid_uid`, `barcode`, atau `qr_token`) | 
| Auth | `POST /api/v1/auth/login` | Publik | Login petugas/admin & terbitkan token Sanctum | 
| Auth | `POST /api/v1/auth/logout` | Sanctum | Hapus token aktif | 
| Auth | `GET /api/v1/auth/me` | Sanctum | Profil user yang sedang login | 
| Master | `GET/POST /api/v1/members`, `GET/PUT /api/v1/members/{uuid}` | Sanctum | Kelola data anggota (termasuk binding `rfid_uid`) | 
| Master | `GET/POST /api/v1/books`, `POST /api/v1/books/{uuid}/copies` | Sanctum | Kelola katalog buku & eksemplar | 
| Scan | `GET /api/v1/scan/member/{code}` | Sanctum | Lookup cepat anggota dari tap `rfid_uid`, `barcode`, atau `qr_token` | 
| Scan | `GET /api/v1/scan/copy/{code}` | Sanctum | Lookup cepat eksemplar buku dari `barcode` atau `qr_token` | 
| Sirkulasi | `POST /api/v1/loans` | Sanctum | Buat transaksi peminjaman (menerima `member_code`/`rfid_uid`/`qr_token`) + auto-visit | 
| Sirkulasi | `POST /api/v1/loans/return` | Sanctum | Proses pengembalian buku (barcode/QR) + hitung denda + auto-visit | 
| Sirkulasi | `POST /api/v1/loan-items/{uuid}/renew` | Sanctum | Perpanjang masa pinjam | 
| Sirkulasi | `GET /api/v1/loans/overdue` | Sanctum | Daftar pinjaman terlambat | 
| Reservasi | `GET/POST /api/v1/reservations` | Sanctum | Buat & kelola antrean reservasi | 
| Denda | `GET /api/v1/fines`, `POST /api/v1/fines/{uuid}/pay` | Sanctum | Daftar & pembayaran denda | 
| Stok & BOS | `POST /api/v1/receipts` | Sanctum | Catat penerimaan buku masuk BOS | 
| Stok & BOS | `POST /api/v1/stocktakes/{uuid}/scan` | Sanctum | Kirim hasil scan eksemplar saat stok opname (dari HP/scanner) | 
| Stok & BOS | `GET /api/v1/copies/{barcode}/movements` | Sanctum | Riwayat kartu pergerakan eksemplar | 
| Kunjungan | `POST /api/v1/visits/class-batch` | Sanctum | Catat kunjungan rombongan kelas literasi | 
| Kalender | `GET /api/v1/calendar/due-date` | Sanctum | Simulasi jatuh tempo dengan hari libur | 
| Laporan | `GET /api/v1/reports/{jenis}` | Sanctum | Data JSON laporan dashboard, buku induk, & statistik | 

## 11. Rekomendasi Teknologi

| Kebutuhan | Pilihan | 
| ----- | ----- | 
| Backend & Auth | Laravel (PHP) + **Laravel Breeze** (Web) + **Laravel Sanctum** (REST API) | 
| Database | MySQL/MariaDB (Single-Tenant, Full UUID `CHAR(36)` menggunakan `Illuminate\Database\Eloquent\Concerns\HasUuids`) | 
| Frontend Web | Blade + Alpine.js + Tailwind CSS | 
| Pembaca Kartu & Barcode | USB RFID Reader (125kHz EM4100 / 13.56MHz Mifare keyboard wedge), Barcode Scanner USB 1D/2D, `picqer/php-barcode-generator`, `simplesoftwareio/simple-qrcode`, cetak thermal via CSS `@media print` | 
| Scan lewat HP | Kamera browser (`html5-qrcode`) atau aplikasi mobile via REST API Sanctum | 
| Optimasi Gambar | `intervention/image` (kompresi otomatis logo sekolah, foto struktur pengelola, sampul buku, & foto anggota ke `.webp`) | 
| Cetak Laporan | `barryvdh/laravel-dompdf` (Buku Induk, Berita Acara Penghapusan, Bebas Pustaka, Piagam Duta Baca, Kartu Anggota) | 
| Impor/Ekspor | `maatwebsite/excel` | 

## 12. Keamanan

* **Full UUID Primary Key:** Penggunaan `CHAR(36)` UUID pada seluruh entitas mencegah tebakan ID berurutan (*IDOR / enumeration*) pada URL maupun REST API.

* **Autentikasi Ganda (Web & API):** Sesi berbasis cookie terenkripsi untuk aplikasi web (Laravel Breeze) dan token ter-hash (`personal_access_tokens` dengan `uuidMorphs`) dengan pembatasan hak akses (*abilities*) dan kedaluwarsa token untuk REST API (Laravel Sanctum).

* **Perlindungan Endpoint Publik & Kiosk:** Rute `/katalog`, `/c/{qr_token}`, `/m/{qr_token}`, dan `/api/v1/public/*` dilindungi `throttle:60,1` dan hanya mengekspos data non-sensitif. Layar Kiosk `/absen` menggunakan sesi PIN terpisah dari sesi login Admin/Petugas.

* **Audit Trail & Append-Only Ledger:** `book_movements` dan `activity_logs` tidak dapat diubah atau dihapus; pengesahan Berita Acara Penghapusan, pencabutan sanksi, dan pembebasan denda wajib mencatat identitas petugas/admin.

* **Backup Otomatis:** Cadangan database harian dengan uji pemulihan berkala.

## 13. Tahapan Pengerjaan

| Tahap | Isi | Perkiraan | 
| ----- | ----- | ----- | 
| 1\. Fondasi UUID, Profil & Struktur Sekolah, Auth | Migrasi skema full UUID, `school_profile` & `school_structures` (upload logo & susunan pengelola), Laravel Breeze (Admin/Petugas) + Laravel Sanctum API (`uuidMorphs`) | 1-2 minggu | 
| 2\. Master Katalog, SIBI & Kartu Multi-Scan | Kategori, rak, sumber dana, buku lokal & impor SIBI, eksemplar, anggota (`rfid_uid`, `barcode`, `qr_token`), `MemberLookupService`, cetak label & kartu | 1-2 minggu | 
| 3\. Sirkulasi & Kalender | Pinjam reguler & paket tahun ajaran (via RFID/Barcode/QR), kembali, perpanjangan, hari libur, denda snapshot | 1-2 minggu | 
| 4\. Pengadaan BOS & Penghapusan | Penerimaan buku BOS, Buku Induk Perpustakaan, Stok Opname, Berita Acara Penghapusan | 1-2 minggu | 
| 5\. Katalog OPAC, Kiosk Kunjungan & PWA | Halaman `/katalog`, Kiosk `/absen` (tap RFID/Barcode/QR), kunjungan rombongan, scan QR kondisional, PWA | 1 minggu | 
| 6\. Reservasi, Sanksi & Notifikasi | Antrean reservasi, sanksi bertahap, pengingat WhatsApp/email terjadwal | 1 minggu | 
| 7\. API Finalisasi & Uji Lapangan | Dokumentasi API Sanctum, impor data awal sekolah, jalan paralel, pelatihan petugas | 1 minggu | 

## 14. Kasus Uji Penting

 1. Seluruh record baru (`school_profile`, `school_structures`, `users`, `members`, `books`, `loans`, dll.) otomatis menghasilkan primary key UUID 36-karakter yang valid, dan token API Sanctum berfungsi normal dengan `tokenable_id` bertipe UUID.

 2. Pemindaian kartu anggota menggunakan **RFID UID**, **Barcode**, maupun **QR Token** pada layar Kiosk `/absen` berhasil mengenali anggota yang sama, menyimpan metode scan yang tepat (`rfid`/`barcode`/`qr`), dan menolak duplikasi dalam 30 menit.

 3. Pemindaian kartu anggota menggunakan **RFID UID**, **Barcode**, maupun **QR Token** pada form Transaksi Peminjaman otomatis memuat profil anggota, mengecek kuota, dan mencatat kunjungan otomatis (*auto-visit*).

 4. Pendaftaran kartu RFID baru (`rfid_uid`) menolak UID yang sudah dipakai oleh anggota lain.

 5. Perubahan nama sekolah, logo, struktur organisasi pengelola (`school_structures`), atau nama/NIP Kepala Sekolah di `school_profile` otomatis memperbarui tampilan profil publik, kop surat, dan blok TTD pada PDF Buku Induk, Berita Acara Penghapusan, Kartu Anggota, dan Piagam Duta Baca.

 6. Login API `POST /api/v1/auth/login` mengembalikan token Sanctum yang valid untuk mengakses `/api/v1/scan/member/{code}` dan `/api/v1/scan/copy/{code}`, sedangkan permintaan tanpa token ditolak dengan status `401 Unauthenticated`.

 7. Mengakses `/katalog` atau `/api/v1/public/catalog` tanpa login menampilkan buku dan stok tersedia, tanpa membocorkan nama peminjam maupun harga beli BOS.

 8. Input kunjungan rombongan kelas mencatat kunjungan seluruh siswa aktif di kelas tersebut beserta nama guru pendamping.

 9. Penerimaan buku BOS mencatat sumber dana, harga satuan, nomor induk, dan menambah baris `masuk` pada `book_movements`.

10. Draf Berita Acara Penghapusan mengunci eksemplar menjadi `usulan_hapus`; setelah disetujui Admin, status berubah menjadi `dihapus`, tercatat di `book_movements` dengan `write_off_id`, dan mengurangi stok aktif pada Kartu Stok Judul.

11. Cetak Buku Induk Perpustakaan tetap menampilkan buku yang sudah dihapus beserta keterangan nomor Berita Acara Penghapusan.

## 15. Pertanyaan Terbuka (perlu diputuskan)

1. Untuk jatuh tempo reguler, pakai **Mode A (geser)** atau **Mode B (hanya hari kerja)**?

2. Tanggal default **Akhir Tahun Ajaran** untuk peminjaman paket kelas diatur di pengaturan sekolah (misalnya 20 Juni) atau dipilih per transaksi?

3. Jenis perangkat RFID yang akan dipakai sekolah: **125 kHz (EM4100)** atau **13.56 MHz (Mifare/e-KTP)**? *(Keduanya didukung oleh reader USB keyboard wedge selama format output UID konsisten).*

4. Notifikasi WhatsApp memakai layanan pihak ketiga (Fonnte/Wablas) atau cukup notifikasi email?

## 16. Rancangan Teknis Laravel + Breeze + Sanctum + PWA

### 16.1 Keputusan teknologi & paket

* **Framework & Auth:** Laravel terbaru + **Laravel Breeze** (stack Blade + Alpine.js + Tailwind CSS) + **Laravel Sanctum** (untuk REST API dengan penyesuaian `$table->uuidMorphs('tokenable')` pada migrasi `personal_access_tokens`).

* **Standar UUID:** Seluruh Model Eloquent menggunakan trait bawaan `Illuminate\Database\Eloquent\Concerns\HasUuids` dengan tipe kolom `CHAR(36)`.

* **Paket Utama:** `picqer/php-barcode-generator`, `simplesoftwareio/simple-qrcode`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `intervention/image`, `html5-qrcode`, `vite-plugin-pwa`.

### 16.2 Urutan migrasi database

1. `school_profile`, `school_structures`, `users`, `personal_access_tokens` (dengan `uuidMorphs`)

2. `member_types`, `members` (memuat `rfid_uid`, `barcode`, `qr_token`)

3. `categories`, `shelves`, `funding_sources`, `books`

4. `purchase_requests`, `procurement_requests`, `procurement_request_items`, `book_receipts`, `book_receipt_items`

5. `book_copies`, `book_write_offs`, `book_write_off_items`

6. `loans`, `loan_items`, `fines`, `book_movements`

7. `reservations`, `stocktakes`, `stocktake_items`

8. `holidays`, `library_hours`, `library_settings`, `member_sanctions`, `visits`, `import_logs`, `activity_logs`

### 16.3 Struktur kode (Web & API)

```
app/
  Enums/            Role, StructureRole, BookFormat, CopyLocation, CopyCondition, MovementType, WriteOffStatus, VisitMethod
  Models/           SchoolProfile, SchoolStructure, User, Member, MemberType, Category, Shelf, FundingSource, Book,
                    BookCopy, BookMovement, Loan, LoanItem, Fine, Reservation, Stocktake, StocktakeItem,
                    ProcurementRequest, ProcurementRequestItem, BookReceipt, BookReceiptItem,
                    BookWriteOff, BookWriteOffItem, Holiday, LibraryHour, LibrarySetting,
                    MemberSanction, Visit, ImportLog, ActivityLog  (semua menggunakan trait HasUuids)
  Services/
    MemberLookupService.php   // resolusi otomatis input scan kartu (rfid_uid -> barcode -> qr_token)
    DueDateCalculator.php     // hitung jatuh tempo reguler & paket tahunan (cache libur O(1))
    FineCalculator.php        // hitung denda hari buka & buku hilang
    LoanService.php           // peminjaman reguler & massal kelas (lockForUpdate) + auto-visit
    ReturnService.php         // pengembalian, denda snapshot, tahan reservasi + auto-visit
    VisitService.php          // kiosk scan (RFID/Barcode/QR), anti-duplikasi 30 menit, rombongan kelas, leaderboard
    FulfillmentService.php    // penerimaan buku BOS, nomor induk, bulk insert eksemplar
    StocktakeService.php      // sesi audit fisik & konversi selisih ke draf penghapusan
    WriteOffService.php       // draf & pengesahan Berita Acara Penghapusan aset
    MovementLogger.php        // state machine lokasi/kondisi + append-only book_movements
  Http/
    Controllers/
      Admin/...               // Web Controller (Blade)
      Api/V1/...              // REST API Controller (JSON Resource, dilindungi Sanctum)
    Resources/                // API Resource (BookResource, MemberResource, CopyScanResource, dll)
routes/
  web.php                     // Rute Publik OPAC, Kiosk, Auth Breeze, & Panel Admin/Petugas
  api.php                     // Rute REST API /api/v1/... (Sanctum)

```

Prinsip: Seluruh logika bisnis berada di lapisan `Services/` sehingga baik Controller Web (Blade) maupun Controller API (Sanctum) memanggil *Service* yang sama tanpa duplikasi kode.

## 17. Detail Pengadaan BOS, Penerimaan Buku Masuk, & Buku Induk

### 17.1 Tujuan & Alur

1. Petugas membuat **Permintaan Pembelian** (opsional) atau langsung mencatat **Penerimaan Buku Masuk (`book_receipts`)** saat paket buku BOS datang dari penyedia SIPLah/toko.

2. Judul buku dapat dipilih dari katalog atau diimpor dari template **Katalog SIBI** (otomatis mengisi ISBN, penulis, edisi, sampul, dan HET).

3. Sistem memisahkan jumlah buku **kondisi baik** (`qty_good`) dan **rusak/salah kirim** (`qty_damaged`).

4. Saat disimpan, sistem melakukan *bulk insert* eksemplar ke `book_copies` (men-generate UUID `Str::uuid()` untuk setiap eksemplar), memberikan **Nomor Induk Perpustakaan**, menyalin harga satuan, tahun beli, dan sumber dana (mis. *BOS Reguler 2026*), serta mencatat mutasi `masuk` pada `book_movements` (tertaut ke `receipt_id`).

### 17.2 Query Status Permintaan & Laporan Buku Induk

**Query Buku Induk Perpustakaan (untuk ekspor PDF/Excel resmi sekolah):**

```
SELECT bc.inventory_number AS no_induk,
       bc.received_at AS tanggal_terima,
       b.title AS judul,
       b.edition AS edisi,
       b.author AS pengarang,
       b.publisher AS penerbit,
       b.year AS tahun_terbit,
       COALESCE(fs.name, bc.donor_name, '-') AS asal_sumber_dana,
       bc.purchase_price AS harga_satuan,
       bc.condition_ AS kondisi,
       CASE WHEN bc.location = 'dihapus'
            THEN CONCAT('Dihapus (', COALESCE(wo.document_number, 'BA Penghapusan'), ')')
            ELSE 'Aktif' END AS keterangan
FROM book_copies bc
JOIN books b ON b.id = bc.book_id
LEFT JOIN funding_sources fs ON fs.id = bc.funding_source_id
LEFT JOIN book_write_off_items woi ON woi.copy_id = bc.id
LEFT JOIN book_write_offs wo ON wo.id = woi.write_off_id AND wo.status = 'disetujui'
WHERE bc.deleted_at IS NULL
ORDER BY bc.received_at ASC, bc.inventory_number ASC;

```

**Query Rekap Nilai Koleksi per Sumber Dana BOS:**

```
SELECT COALESCE(CAST(bc.purchase_year AS CHAR), 'Tidak Diketahui') AS tahun_beli,
       COALESCE(fs.name, 'Tanpa Sumber Dana') AS sumber_dana,
       bc.acquisition_type AS cara_perolehan,
       COUNT(*) AS total_eksemplar,
       SUM(CASE WHEN bc.location != 'dihapus' THEN 1 ELSE 0 END) AS eksemplar_aktif,
       SUM(CASE WHEN bc.location = 'dihapus' THEN 1 ELSE 0 END) AS eksemplar_dihapus,
       COALESCE(SUM(CASE WHEN bc.location != 'dihapus' THEN bc.purchase_price ELSE 0 END), 0) AS nilai_aset_aktif
FROM book_copies bc
LEFT JOIN funding_sources fs ON fs.id = bc.funding_source_id
WHERE bc.deleted_at IS NULL
GROUP BY bc.purchase_year, fs.name, bc.acquisition_type
ORDER BY bc.purchase_year DESC, fs.name ASC;

```