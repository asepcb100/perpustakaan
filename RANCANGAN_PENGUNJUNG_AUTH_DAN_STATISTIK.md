# Rancangan: Pendaftaran & Login Pengunjung, Pemisahan Login Admin, Menu Pengunjung, Tabel Baru, Statistik Website

Dokumen ini adalah rancangan implementasi (belum implementasi kode) untuk fitur:
- Registrasi dan login akun **pengunjung** (manual + Google)
- Alur persetujuan admin (pending → aktif/ditolak)
- Baca buku online + riwayat membaca
- Pemisahan URL login **pengunjung** vs **admin/petugas**
- Menu pengunjung dan struktur tabel baru
- Statistik pengunjung website

---

## 1. Pemisahan URL login

| Akses | URL | Keterangan |
|-------|-----|------------|
| Pengunjung | `GET/POST /login` | Halaman login pengunjung (publik). |
| Admin/Petugas | `GET/POST /admin/login` | Halaman login khusus admin/petugas. |

### Aturan redirect dan gate (usulan)
- **Login pengunjung (`/login`)**
  - Setelah autentikasi berhasil, cek status akun di tabel **`members`** (`members.status`):
    - `aktif` → redirect ke area member, mis. `/member` (atau halaman sebelumnya yang diizinkan).
    - `pending` → redirect ke `/menunggu-persetujuan` (tidak bisa akses konten baca online).
    - `ditolak` / `nonaktif` → logout + tampilkan pesan (opsional halaman `/akun-ditolak` dengan `rejection_note`).
  - Akun dengan role admin/petugas **tidak** dipaksa lewat alur ini kecuali kebijakan ditentukan; umumnya admin memakai `/admin/login`.

- **Login admin (`/admin/login`)**
  - Hanya akun dengan role **admin/petugas** yang diizinkan masuk.
  - Jika kredensial benar tetapi role adalah **pengunjung** → tolak (pesan jelas), jangan masuk dashboard admin.
  - Sukses → redirect ke `/dashboard` (sesuai perilaku saat ini).

- **Keputusan desain:** admin/petugas tetap login lewat tabel `users`; **pengunjung/member login memakai tabel `members` tersendiri** (bukan profil di `users`, bukan sekadar role). Guard/auth member memakai model `Member`.

---

## 2. Alur registrasi dan persetujuan (pengunjung)

### 2.1 Registrasi manual (`/daftar`)
1. Pengunjung mengisi formulir: nama lengkap, email, no. HP, password (+ konfirmasi), opsional alamat/asal.
2. Sistem membuat **satu record `members`** dengan email, password (di-hash), dan `status = pending`.
3. Tampilkan halaman informasi: **“Pendaftaran diterima, menunggu persetujuan admin.”** (route `/menunggu-persetujuan`).

### 2.2 Registrasi / login dengan Google (Laravel Socialite, usulan)
- Tombol: “Daftar/Masuk dengan Google”.
- Alur callback:
  - Ambil identitas Google (email, `google_id`, nama; pastikan email terverifikasi oleh provider sesuai kebijakan).
  - **Jika** sudah ada user terhubung (`google_id` atau email yang cocok, sesuai aturan link akun):
    - `status != aktif` → arahkan ke `/menunggu-persetujuan` atau tampilkan pesan sesuai `status` (`ditolak`/`nonaktif`).
    - `status == aktif` → login dan redirect ke area pengunjung.
  - **Jika** belum ada member:
    - buat record `members` (email dari Google, `password` nullable, `google_id`, `google_email`, `avatar_url`, `status = pending`),
    - redirect ke `/menunggu-persetujuan`.
- Catatan keamanan: hindari pengambilan alih akun; jika email sudah ada dengan password manual, tentukan kebijakan (mis. wajib login manual dulu lalu link Google) — putuskan saat implementasi.

### 2.3 Persetujuan admin
- Menu admin (mis. modul “Member” / “Calon Member”): daftar member dari tabel `members` dengan filter status (`pending`, `aktif`, `ditolak`, `nonaktif`).
- Aksi:
  - **Setujui** → `status = aktif`, isi `approved_by`, `approved_at`, kosongkan/pertahankan `rejection_note` sesuai kebijakan; opsional kirim notifikasi/email “Akun aktif, silakan login”.
  - **Tolak** → `status = ditolak`, isi `rejection_note` (opsional); saat pengunjung login atau membuka halaman status, tampilkan catatan.
- **Nonaktifkan** (opsional) untuk akun yang sebelumnya aktif.

### 2.4 Status yang disarankan
| Status | Arti | Akses baca online |
|--------|------|-------------------|
| `pending` | Menunggu persetujuan | Tidak |
| `aktif` | Disetujui | Ya (jika buku memenuhi syarat) |
| `ditolak` | Ditolak admin | Tidak |
| `nonaktif` | Dinonaktifkan | Tidak |

---

## 3. Menu & UI pengunjung/member

Area pengunjung/member tetap memakai **gaya visual halaman `/beranda`** (layout `resources/views/layouts/landing.blade.php`): navbar biru, search hero, kartu buku, footer, dan warna yang sama. Header (navbar) dan footer publik/umum sebaiknya dipecah menjadi **partial** agar tidak duplikat, misalnya:
- `resources/views/partials/public/header.blade.php`
- `resources/views/partials/public/footer.blade.php`

Layout `layouts/landing.blade.php` tinggal `@include('partials.public.header')` dan `@include('partials.public.footer')`. Partial ini dipakai bersama oleh halaman publik (`/beranda`, `/katalog`, `/profil`, `/login`, `/daftar`, status) dan area member (`/member/*`), dengan penyesuaian menu lewat variabel, mis. `$headerVariant = 'public' | 'member'`. Tidak membuat layout visual terpisah yang baru.

Prefix URL yang disarankan: `/member/*` dengan middleware: sudah login sebagai **member** **dan** `members.status = aktif` (kecuali halaman status: pending/ditolak).

| Menu | Route (contoh) | Deskripsi |
|------|----------------|-----------|
| Beranda Member | `GET /member` | **UI mengikuti `/beranda`**. Hero + pencarian + buku terpopuler/rekomendasi. Ditambah kartu ringkasan member: status akun, buku terakhir dibaca, total riwayat. |
| Katalog Buku | `GET /katalog` (publik) / `GET /member/katalog` | Tetap memakai UI katalog yang ada; untuk member, tombol **“Baca Online”** aktif jika buku eligible. |
| Koleksi Buku Online | `GET /member/buku-online` | Halaman dengan gaya katalog: daftar buku yang dapat dibaca online (`file_url` ada dan format sesuai aturan). |
| Baca Buku (reader) | `GET /member/baca/{book}` | Halaman baca dengan navbar/footer sama; body reader (embed PDF / arahkan ke `file_url`). Mencatat/update riwayat. |
| Riwayat Membaca | `GET /member/riwayat` | **Menu tambahan utama.** Gaya kartu katalog: judul buku, sampul, waktu terakhir dibaca, status/progress, tombol “Lanjut Baca”. Bisa filter/search sederhana. |
| Profil Saya | `GET /member/profil` | Gaya halaman `/profil`: identitas akun + status persetujuan; tampilkan `rejection_note` jika ditolak. Tombol logout. |

### Penyesuaian navbar/footer member
- Navbar/footer memakai **partial yang sama** dengan halaman publik. Bedanya hanya variant `member`: menu tambahan **Beranda, Katalog, Buku Online, Riwayat, Profil**, serta kanan atas menampilkan nama member + tombol **Keluar**.
- Partial header dapat menerima `$school`, `$headerVariant`, `$member` (nama/status), dan daftar menu aktif; partial footer menerima `$school` agar Jam Layanan/kontak tetap dari DB.
- Jika status `pending`/`ditolak`, member diarahkan ke halaman status dengan gaya landing (kartu besar + ilustrasi) dan tanpa menu baca online/riwayat.
- Footer tetap sama seperti `/beranda` ( Jam Layanan, kontak dari `SchoolProfile`, tautan katalog/profil ).
- Avatar fallback memakai inisial nama; jika ada foto profil di masa depan, bisa ditambahkan kolom baru.

### Halaman/status khusus (tetap gaya landing)
| Halaman | Route (contoh) | Keterangan |
|---------|----------------|------------|
| Daftar pengunjung/member | `GET/POST /daftar` | Registrasi manual + opsi Google, ditampilkan dengan layout landing. |
| Menunggu persetujuan | `GET /menunggu-persetujuan` | Kartu/info dengan gaya landing setelah daftar/login saat status `pending`. |
| Akun ditolak/nonaktif | `GET /akun-ditolak` (opsional) | Tampilkan pesan dan `rejection_note` dengan gaya landing. |

### Aturan “Baca Online” (usulan)
- Buku dianggap **eligible** jika, misalnya: `books.file_url` tidak kosong **dan** `books.format` ∈ {`digital`, `campuran`} (sesuaikan enum `BookFormat` yang ada).
- Jika pengunjung belum login → arahkan ke `/login` (pengunjung) dengan pesan jelas.
- Jika login tetapi `status != aktif` → blokir dengan pesan (“Akun belum disetujui” / sesuai status).

---

## 4. Tabel baru (usulan)

> Nama tabel/kolom dapat disesuaikan dengan konvensi Laravel dan struktur repo (uuid vs bigint). Di bawah ini usulan konseptual.

### 4.1 `members`
Tabel utama untuk **login pengunjung/member**. Berisi kredensial (email/password atau Google), data profil, dan status persetujuan. Admin/petugas tetap di `users`.

| Kolom | Tipe (usulan) | Keterangan |
|-------|----------------|------------|
| `id` | PK (uuid/bigint) | |
| `name` | string | Nama lengkap member. |
| `email` | string, unique | Email untuk login (juga dipakai untuk cocokkan Google). |
| `password` | string, nullable | Hash password; **nullable** untuk member yang daftar/login via Google. |
| `google_id` | string, nullable, unique | ID akun Google (subject) jika pakai Google. |
| `google_email` | string, nullable | Email dari Google (bisa sama dengan `email`). |
| `avatar_url` | string, nullable | Foto profil dari Google (opsional). |
| `email_verified_at` | timestamp, nullable | Verifikasi email / Google email terverifikasi. |
| `remember_token` | string, nullable | Token “ingat saya”. |
| `phone` | string, nullable | No. HP/WA. |
| `address` | text, nullable | Alamat. |
| `origin` | string, nullable | Asal (sekolah/instansi/umum). |
| `status` | enum/string | `pending` \| `aktif` \| `ditolak` \| `nonaktif` (default `pending`). |
| `approved_by` | FK → `users.id`, nullable | Admin/petugas yang menyetujui/ubah status terakhir. |
| `approved_at` | timestamp, nullable | Waktu persetujuan. |
| `rejection_note` | text, nullable | Alasan penolakan (ditampilkan ke member). |
| `last_login_at` | timestamp, nullable | Informasi login terakhir (opsional). |
| `created_at`, `updated_at` | timestamps | |

**Index/usulan tambahan:** `email` (unique), `google_id` (unique saat tidak null), `status`. Jika ada kasus email sama dengan akun Google berbeda, tentukan kebijakan link akun saat implementasi.

### 4.2 `reading_histories`
Riwayat membaca buku online oleh **member**.

| Kolom | Tipe (usulan) | Keterangan |
|-------|----------------|------------|
| `id` | PK | |
| `member_id` | FK → `members.id` | Member yang membaca. |
| `book_id` | FK → `books.id` | Buku yang dibaca. |
| `started_at` | timestamp | Pertama kali membuka/memulai sesi baca (atau pertama tercatat). |
| `last_read_at` | timestamp | Terakhir dibuka/diperbarui. |
| `ended_at` | timestamp, nullable | Opsional (jika ada penanda selesai). |
| `progress_percent` | unsigned integer, nullable | 0–100, opsional jika reader mendukung. |
| `progress_note` | string, nullable | Alternatif bebas (mis. “halaman 12”), opsional. |
| `source` | string, nullable | Mis. `web` (default). |
| `created_at`, `updated_at` | timestamps | |

**Index usulan:** (`member_id`, `last_read_at`), (`member_id`, `book_id`). Relasi: `Member::hasMany(ReadingHistory::class)` dan `ReadingHistory::belongsTo(Member::class)`.

### 4.3 Pemisahan `users` dan `members`
- `users`: khusus **admin/petugas** (akses `/dashboard`, `/admin/login`, modul).
- `members`: khusus **pengunjung/member** (akses `/login` pengunjung, `/member/*`).
- Tidak perlu menambah role `pengunjung` di `users` karena login member memakai guard/model tersendiri. Jika suatu hari ingin guard tunggal, baru pertimbangkan `role` di `users` + sinkronisasi ke `members`.

### 4.4 Audit trail dengan `spatie/laravel-activitylog`
Gunakan paket **`spatie/laravel-activitylog`** sebagai sumber pencatatan aktivitas/audit, sehingga tidak perlu membuat tabel `member_status_logs` sendiri.

- Install: `composer require spatie/laravel-activitylog`, lalu publish/migrate migration paket tersebut (`activity_log`).
- Model yang dicatat: `Member` (register, verifikasi Google, perubahan status, login), `Book` (opsional saat akses baca online), dan `User` admin/petugas sebagai actor.
- Trait: tambahkan `Spatie\Activitylog\Traits\LogsActivity` pada model `Member` (dan model lain yang perlu). Atur `getActivitylogOptions()` dengan `logFillable()` atau daftar kolom tertentu, serta `logOnlyDirty()` agar hanya perubahan yang tercatat.
- Event yang dicatat minimal:
  - `member.registered` (manual/Google)
  - `member.approved` / `member.rejected` / `member.deactivated` (dengan `causer` = admin/petugas)
  - `member.login` / `member.google_linked` (opsional)
  - `member.reading_started` (opsional; agar riwayat baca tetap rapi di `reading_histories`, activitylog sebagai pelengkap audit)
- Simpan metadata penting via `->withProperties([...])` (mis. `old_status`, `new_status`, `method`, `ip_hash` — jangan simpan password/token).
- Tampilan admin: halaman “Aktivitas Member” / tab di detail member menampilkan `activity_log` (causer, description, properties, waktu).
- Catatan: `approved_by`, `approved_at`, `rejection_note` di `members` tetap dipakai sebagai status terkini; `activity_log` dipakai untuk riwayat perubahan/audit.

---

## 5. Statistik pengunjung website

Tujuan: mencatat kunjungan/akses halaman website (beranda, katalog, detail buku, dll.) dan menampilkannya di dashboard admin.

### 5.1 Tabel usulan `site_visits`
Mencatat pageview/kunjungan yang relevan (dengan pembatasan agar tidak membengkak).

| Kolom | Tipe (usulan) | Keterangan |
|-------|----------------|------------|
| `id` | PK | |
| `visited_at` | timestamp | Waktu kunjungan (bisa sama dengan `created_at`). |
| `visit_date` | date | Denormalisasi untuk agregasi harian (index). |
| `path` | string, nullable | Contoh: `/`, `/beranda`, `/katalog`, `/katalog/{slug}` (atau path hasil resolve). |
| `route_name` | string, nullable | Nama route Laravel jika ada. |
| `ip_hash` | string, nullable | Hash dari IP (hindari simpan IP mentah jika ingin privasi lebih baik). |
| `user_agent` | string/text, nullable | Dipotong sesuai kebutuhan. |
| `user_id` | FK → `users.id`, nullable | Jika yang login admin/petugas. |
| `member_id` | FK → `members.id`, nullable | Jika yang login pengunjung/member. |
| `session_id` | string, nullable | Untuk estimasi “pengunjung unik” kasar per sesi. |
| `created_at`, `updated_at` | timestamps | |

**Index usulan:** (`visit_date`), (`path`, `visit_date`).

### 5.2 Strategi pencatatan (pragmatis)
- Implementasi via **middleware** (atau service khusus) yang dijalankan pada request halaman publik yang ditentukan (mis. `landing.*`, beranda, katalog, detail). Hindari mencatat setiap request aset/AJAX yang tidak perlu.
- **Throttle ringan** untuk mengurangi duplikat: misalnya maksimal 1 pencatatan per `(session_id atau ip_hash)` per path dalam rentang waktu pendek (contoh 5–10 menit), atau 1x per sesi per halaman kunci — tentukan saat implementasi.
- Jangan simpan data sensitif berlebihan; pertimbangkan retensi data (hapus data lama berkala) jika volume besar.

### 5.3 Metrik yang ditampilkan di dashboard admin (usulan)
- **Hari ini / 7 hari / 30 hari:** total pageview dan estimasi pengunjung unik (berdasarkan `session_id` atau `ip_hash` unik).
- **Grafik tren harian** (7 atau 30 hari terakhir).
- **Halaman teratas** (Top paths/route): contoh Beranda (`/` atau `/beranda`), Katalog, Detail buku.
- **Opsional:** perbandingan trafik login vs anonim (`user_id`/`member_id` null vs tidak null), filter admin/petugas vs member jika diperlukan.

### 5.4 Catatan pemisahan konsep
- **Statistik pengunjung website** (`site_visits`) = trafik/akses halaman situs (publik + area tertentu sesuai pencatatan).
- **Data kunjungan perpustakaan fisik** (jika ada modul kunjungan/presensi keperpustakaan) adalah domain berbeda; jangan dicampur kecuali memang dirancang terintegrasi.

---

## 6. Ringkasan perubahan area (cek cepat)

| Area | Perubahan utama |
|------|------------------|
| Routes | Tambah `/admin/login`, `/daftar`, `/menunggu-persetujuan`, grup `/member/*` (atau `/pengunjung/*`), proteksi middleware role/status. |
| Auth | Logika login memisahkan konteks admin vs pengunjung; gate status pengunjung. |
| Google OAuth | Socialite + env + callback; link/buat user + profil pending jika baru. |
| Admin UI | Menu pengelolaan pengunjung (list, setujui/tolak/nonaktif), statistik website di dashboard. |
| Pengunjung UI | **Memakai layout `/beranda`** (`layouts.landing`), menu tambahan Riwayat/Buku Online/Profil, halaman baca online & riwayat bergaya katalog. |
| DB/Audit | Migration: `members` (email/password/google/status), `reading_histories` (`member_id`), `site_visits` (opsional `member_id`), `activity_log` dari `spatie/laravel-activitylog` (menggantikan `member_status_logs`). |

---

## 7. Urutan implementasi yang disarankan (fase)
1. Install & konfigurasi **`spatie/laravel-activitylog`** + pemisahan login (admin vs member) dan middleware dasar.
2. **Registrasi member manual** + halaman menunggu persetujuan + admin setujui/tolak (aktivitas tercatat di `activity_log`).
3. **Baca online + riwayat membaca** (manfaatkan `books.file_url`, `BookFormat`).
4. **Login Google** (Socialite) untuk registrasi/login member.
5. **Statistik website** (`site_visits` + middleware + widget/dashboard admin).

---

*Dokumen ini dapat diperbarui saat detail UI/teknis final (nama route pasti, nama tabel final, library reader PDF) disepakati.*