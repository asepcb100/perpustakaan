# Rencana Pengembangan Per Fase (Fokus: Model & Migration)
## Sistem Manajemen Perpustakaan Sekolah (Single-Tenant)

Rencana ini difokuskan pada **model, migration, dan pendukung data layer** (enum/factory/seeder) saja. Controller, UI, service logic lengkap, dan API endpoint dikerjakan setelah fondasi data stabil.

## Hasil Cek Sistem (Saat Ini)

- Laravel terpasang + **Breeze** + **Sanctum** sudah ada.
- Model existing: `app/Models/User.php` (sudah `HasApiTokens`, belum `HasUuids`).
- Migration existing (default Laravel/Sanctum):
  - `0001_01_01_000000_create_users_table.php` (`users` bigint id, sessions, reset tokens)
  - `0001_01_01_000001_create_cache_table.php`
  - `0001_01_01_000002_create_jobs_table.php`
  - `2026_12_11_032922_create_personal_access_tokens_table.php` (`morphs` bigint)
- Belum ada: model/migration domain perpustakaan, enum, factory domain, seeder domain.
- `routes/api.php` sudah ada (endpoint `/user` default Sanctum).
- Catatan penting: rancangan memakai **UUID `CHAR(36)` untuk semua tabel domain**; migration default `users`/`personal_access_tokens` saat ini belum UUID, jadi perlu penyesuaian di Fase 0.

## Konvensi Data Layer

- Semua tabel domain: primary key UUID (`$table->uuid('id')->primary()`).
- Semua model domain: `use HasUuids;` (+ `HasFactory` bila perlu).
- Tabel pivot/detail tetap UUID untuk FK.
- Gunakan `foreignUuid()`/`uuid()` konsisten; index sesuai rancangan bab 5.3.
- Soft delete hanya untuk entitas yang butuh riwayat aman (`users`, `members`, `books`, `book_copies` sesuai kebutuhan).
- `book_movements` dan `activity_logs` bersifat append-only (tanpa update/delete di aplikasi).
- Status/lokasi/kondisi memakai enum PHP (`app/Enums`) + cast di model.

## Fase 0 — Fondasi UUID & Auth Data (dikerjakan dulu)

**Tujuan:** menyamakan instalasi Breeze/Sanctum dengan standar UUID.

### Migration (ubah/buat)
- Ubah `create_users_table`:
  - `users.id` -> UUID, tambah `role`, `phone`, `is_active`, `last_login_at`.
  - sesuaikan `sessions.user_id` ke UUID.
  - sesuaikan `password_reset_tokens` tetap by email (tidak perlu UUID id).
- Ubah `create_personal_access_tokens_table`:
  - ganti `$table->morphs('tokenable')` menjadi `$table->uuidMorphs('tokenable')`.
  - (opsional saat fresh migration) jadikan id UUID juga.
- Buat `create_school_profiles_table`.
- Buat `create_school_structures_table`.
- Buat `create_activity_logs_table`.

### Model
- `User` (update: `HasUuids`, cast role/bool/datetime).
- `SchoolProfile` (`HasUuids`).
- `SchoolStructure` (`HasUuids`).
- `ActivityLog` (`HasUuids`).

### Enum / Seeder
- Enum: `Role`, `StructureRole`.
- Seeder: `AdminUserSeeder`, `SchoolProfileSeeder` (profil default).

### Kriteria Selesai
- `php artisan migrate:fresh --seed` sukses.
- User/token Sanctum tersimpan dengan UUID.
- Relasi dasar: `SchoolStructure` milik konteks sekolah tunggal (tanpa `school_id`), `ActivityLog` ke `User`.

## Fase 1 — Master Data Katalog & Keanggotaan

**Tujuan:** semua master untuk identitas anggota dan koleksi buku.

### Migration
- `create_member_types_table`.
- `create_members_table` (nama, NIS/NIP, rombel, kontak, `rfid_uid`, `barcode`, `qr_token`, status, expired, is_group, soft delete).
- `create_categories_table`.
- `create_shelves_table`.
- `create_funding_sources_table`.
- `create_books_table` (metadata lokal+SIBI, `source`, `cover_url`, `file_url`, `format`, `grade_level`, HET/harga, soft delete).
- Index unik: `members.rfid_uid`, `members.barcode`, `members.qr_token`, `books.isbn`, barcode/copy codes sesuai kebutuhan.

### Model
- `MemberType`, `Member`, `Category`, `Shelf`, `FundingSource`, `Book`.

### Enum / Seeder
- Enum: `MemberKind` (siswa/guru/staf/kelompok), `BookSource` (lokal/sibi), `BookFormat` (cetak/pdf/audio).
- Seeder: `MemberTypeSeeder` (Siswa/Guru/Staf/Paket Kelas default), `CategorySeeder` contoh, `LibrarySetting` placeholder bila diperlukan.

### Kriteria Selesai
- CRUD-level model siap (fillable/cast/relasi).
- Relasi: `Member->memberType`, `Book->category`, `Book->shelf`.
- Factory untuk `Member`, `Book`.

## Fase 2 — Eksemplar, Sirkulasi, Denda, Kalender

**Tujuan:** data transaksi peminjaman/pengembalian.

### Migration
- `create_book_copies_table` (book_id, barcode, qr_token, inventory_number, kondisi, lokasi, sumber dana, harga, tahun beli, soft delete).
- `create_holidays_table`.
- `create_library_hours_table`.
- `create_library_settings_table`.
- `create_loans_table`.
- `create_loan_items_table` (due_date, due_date_original, returned_at, status, snapshot).
- `create_fines_table` (snapshot: days_late, rate_applied, admin_fee, amount, paid).
- `create_book_movements_table` (append-only ledger).
- `create_visits_table`.

### Model
- `BookCopy`, `Holiday`, `LibraryHour`, `LibrarySetting`, `Loan`, `LoanItem`, `Fine`, `BookMovement`, `Visit`.

### Enum
- `CopyLocation`, `CopyCondition`, `LoanStatus` (dipinjam/kembali/terlambat/hilang/rusak), `MovementType`, `VisitMethod`.

### Kriteria Selesai
- Relasi: `Loan->member/user/items`, `LoanItem->loan/copy/fine`, `BookCopy->book/movements`.
- Cast tanggal/decimal/bool benar.
- `BookMovement` tanpa mass-update pola hapus (hanya create).
- Factory untuk `BookCopy`, `Loan`, `LoanItem`.

## Fase 3 — Pengadaan BOS, Stok Opname, Penghapusan Aset

**Tujuan:** data siklus aset masuk-audit-hapus.

### Migration
- `create_purchase_requests_table` (opsional/sederhana).
- `create_procurement_requests_table`.
- `create_procurement_request_items_table`.
- `create_book_receipts_table`.
- `create_book_receipt_items_table`.
- `create_stocktakes_table`.
- `create_stocktake_items_table`.
- `create_book_write_offs_table`.
- `create_book_write_off_items_table`.
- Tambah FK/kolom keterkaitan ke `book_movements` (`receipt_id`, `write_off_id`) bila belum ada.

### Model
- `ProcurementRequest`, `ProcurementRequestItem`, `BookReceipt`, `BookReceiptItem`, `Stocktake`, `StocktakeItem`, `BookWriteOff`, `BookWriteOffItem` (+ `PurchaseRequest` bila dipakai).

### Enum
- `ProcurementStatus`, `WriteOffStatus`, `StocktakeStatus` (jika dipakai).

### Kriteria Selesai
- Relasi penerimaan -> item -> copy -> funding source terbentuk.
- Write-off item mengunci referensi ke copy & BA.
- Factory/seeder minimal untuk pengujian laporan Buku Induk.

## Fase 4 — Reservasi, Sanksi, Notifikasi/Log Pendukung

**Tujuan:** data pendukung otomasi dan kepatuhan aturan.

### Migration
- `create_reservations_table`.
- `create_member_sanctions_table`.
- `create_import_logs_table`.
- (opsional) tabel notifikasi/queue bawaan Laravel jika dipakai (`notifications`, `jobs`, `failed_jobs` sudah ada).

### Model
- `Reservation`, `MemberSanction`, `ImportLog`.

### Enum
- `ReservationStatus` (menunggu/siap_diambil/dipenuhi/kadaluarsa/batal), `SanctionType`.

### Kriteria Selesai
- Relasi: `Reservation->book/member/copy`, `MemberSanction->member`.
- Index antrean reservasi (`book_id`, `status`, `queued_at`).

## Urutan Eksekusi yang Disarankan

1. Fase 0 (wajib pertama, karena UUID memengaruhi semua FK).
2. Fase 1.
3. Fase 2.
4. Fase 3.
5. Fase 4.

## Cakupan "Model & Migration" per Fase (Checklist)

- [ ] Migration dengan tipe kolom/index/FK benar.
- [ ] Model dengan `HasUuids`, `$fillable`/`$guarded`, `casts()`, relasi.
- [ ] Enum untuk status/kondisi/lokasi.
- [ ] Factory untuk entitas utama.
- [ ] Seeder minimal untuk data default (admin, profil sekolah, member type, setting).
- [ ] `php artisan migrate:fresh --seed` lulus.
- [ ] Test schema/model dasar (buat record, relasi, constraint unik) lulus.
