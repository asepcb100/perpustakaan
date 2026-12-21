<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\BookReceipt;
use App\Models\BookReceiptItem;
use App\Models\BookWriteOff;
use App\Models\BookWriteOffItem;
use App\Models\Category;
use App\Models\Fine;
use App\Models\FundingSource;
use App\Models\Holiday;
use App\Models\ImportLog;
use App\Models\LibraryHour;
use App\Models\LibrarySetting;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\MemberSanction;
use App\Models\MemberType;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\Publisher;
use App\Models\Reservation;
use App\Models\SchoolProfile;
use App\Models\SchoolStructure;
use App\Models\Shelf;
use App\Models\Stocktake;
use App\Models\StocktakeItem;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Support\Facades\Route;

class ModuleMenu
{
    public static function url(string $slug): string
    {
        if (Route::has($slug.'.index')) {
            return route($slug.'.index');
        }

        return route('modules.show', $slug);
    }

    public static function stats(): array
    {
        return [
            'school_profiles' => SchoolProfile::count(),
            'users' => User::count(),
            'members' => Member::count(),
            'books' => Book::count(),
            'book_copies' => BookCopy::count(),
            'loans' => Loan::count(),
            'visits' => Visit::count(),
            'fines' => Fine::count(),
        ];
    }

    public static function groups(): array
    {
        return [
            [
                'title' => 'Master Sekolah & Pengguna',
                'icon' => 'school',
                'items' => [
                    ['label' => 'Profil Sekolah', 'slug' => 'school-profiles', 'model' => 'SchoolProfile', 'count' => SchoolProfile::count(), 'desc' => 'Identitas sekolah, NPSN, kop & TTD'],
                    ['label' => 'Struktur Pengelola', 'slug' => 'school-structures', 'model' => 'SchoolStructure', 'count' => SchoolStructure::count(), 'desc' => 'Penanggung jawab & petugas perpustakaan'],
                    ['label' => 'Pengguna', 'slug' => 'users', 'model' => 'User', 'count' => User::count(), 'desc' => 'Akun admin dan petugas'],
                ],
            ],
            [
                'title' => 'Keanggotaan',
                'icon' => 'users',
                'items' => [
                    ['label' => 'Jenis Anggota', 'slug' => 'member-types', 'model' => 'MemberType', 'count' => MemberType::count(), 'desc' => 'Aturan pinjam per jenis anggota'],
                    ['label' => 'Anggota', 'slug' => 'members', 'model' => 'Member', 'count' => Member::count(), 'desc' => 'Siswa, guru, staf, rombongan'],
                    ['label' => 'Sanksi Anggota', 'slug' => 'member-sanctions', 'model' => 'MemberSanction', 'count' => MemberSanction::count(), 'desc' => 'Peringatan dan suspend'],
                    ['label' => 'Persetujuan Member', 'slug' => 'member-approvals', 'model' => 'Member', 'count' => Member::where('status', Member::STATUS_PENDING)->count(), 'desc' => 'Setujui/tolak akun pengunjung'],
                ],
            ],
            [
                'title' => 'Katalog & Koleksi',
                'icon' => 'books',
                'items' => [
                    ['label' => 'Kategori', 'slug' => 'categories', 'model' => 'Category', 'count' => Category::count(), 'desc' => 'Klasifikasi koleksi'],
                    ['label' => 'Rak', 'slug' => 'shelves', 'model' => 'Shelf', 'count' => Shelf::count(), 'desc' => 'Lokasi rak buku'],
                    ['label' => 'Sumber Dana', 'slug' => 'funding-sources', 'model' => 'FundingSource', 'count' => FundingSource::count(), 'desc' => 'BOS, hibah, donasi'],
                    ['label' => 'Penerbit', 'slug' => 'publishers', 'model' => 'Publisher', 'count' => Publisher::count(), 'desc' => 'Penerbit & lembaga penyedia buku'],
                    ['label' => 'Buku', 'slug' => 'books', 'model' => 'Book', 'count' => Book::count(), 'desc' => 'Katalog judul buku/SIBI'],
                    ['label' => 'Eksemplar Buku', 'slug' => 'book-copies', 'model' => 'BookCopy', 'count' => BookCopy::count(), 'desc' => 'Nomor induk, barcode, QR, kondisi'],
                ],
            ],
            [
                'title' => 'Sirkulasi',
                'icon' => 'loan',
                'items' => [
                    ['label' => 'Peminjaman', 'slug' => 'loans', 'model' => 'Loan', 'count' => Loan::count(), 'desc' => 'Transaksi pinjam reguler/paket'],
                    ['label' => 'Detail Peminjaman', 'slug' => 'loan-items', 'model' => 'LoanItem', 'count' => LoanItem::count(), 'desc' => 'Item buku per transaksi'],
                    ['label' => 'Denda', 'slug' => 'fines', 'model' => 'Fine', 'count' => Fine::count(), 'desc' => 'Denda keterlambatan/hilang'],
                    ['label' => 'Reservasi', 'slug' => 'reservations', 'model' => 'Reservation', 'count' => Reservation::count(), 'desc' => 'Antrean buku tidak tersedia'],
                    ['label' => 'Kunjungan', 'slug' => 'visits', 'model' => 'Visit', 'count' => Visit::count(), 'desc' => 'Absensi kunjungan/kiosk/rombongan'],
                ],
            ],
            [
                'title' => 'Pengadaan & Aset BOS',
                'icon' => 'asset',
                'items' => [
                    ['label' => 'Permintaan Pengadaan', 'slug' => 'procurement-requests', 'model' => 'ProcurementRequest', 'count' => ProcurementRequest::count(), 'desc' => 'Usulan/pengadaan buku'],
                    ['label' => 'Item Pengadaan', 'slug' => 'procurement-request-items', 'model' => 'ProcurementRequestItem', 'count' => ProcurementRequestItem::count(), 'desc' => 'Rincian judul diminta'],
                    ['label' => 'Penerimaan Buku', 'slug' => 'book-receipts', 'model' => 'BookReceipt', 'count' => BookReceipt::count(), 'desc' => 'Buku masuk dari BOS/hibah'],
                    ['label' => 'Item Penerimaan', 'slug' => 'book-receipt-items', 'model' => 'BookReceiptItem', 'count' => BookReceiptItem::count(), 'desc' => 'Rincian buku diterima'],
                    ['label' => 'Stok Opname', 'slug' => 'stocktakes', 'model' => 'Stocktake', 'count' => Stocktake::count(), 'desc' => 'Sesi audit fisik koleksi'],
                    ['label' => 'Item Stok Opname', 'slug' => 'stocktake-items', 'model' => 'StocktakeItem', 'count' => StocktakeItem::count(), 'desc' => 'Hasil cek per eksemplar'],
                    ['label' => 'Penghapusan Buku', 'slug' => 'book-write-offs', 'model' => 'BookWriteOff', 'count' => BookWriteOff::count(), 'desc' => 'Berita acara penghapusan aset'],
                    ['label' => 'Item Penghapusan', 'slug' => 'book-write-off-items', 'model' => 'BookWriteOffItem', 'count' => BookWriteOffItem::count(), 'desc' => 'Eksemplar yang dihapus'],
                    ['label' => 'Pergerakan Buku', 'slug' => 'book-movements', 'model' => 'BookMovement', 'count' => BookMovement::count(), 'desc' => 'Ledger mutasi eksemplar'],
                ],
            ],
            [
                'title' => 'Laporan',
                'icon' => 'report',
                'items' => [
                    ['label' => 'Laporan Perpustakaan', 'slug' => 'reports', 'model' => 'Visit', 'count' => Visit::count(), 'desc' => 'Rekap kunjungan, sirkulasi, dan keterlambatan'],
                ],
            ],
            [
                'title' => 'Pengaturan & Log',
                'icon' => 'settings',
                'items' => [
                    ['label' => 'Hari Libur', 'slug' => 'holidays', 'model' => 'Holiday', 'count' => Holiday::count(), 'desc' => 'Libur nasional/sekolah'],
                    ['label' => 'Jam Operasional', 'slug' => 'library-hours', 'model' => 'LibraryHour', 'count' => LibraryHour::count(), 'desc' => 'Jam buka/tutup perpustakaan'],
                    ['label' => 'Pengaturan', 'slug' => 'library-settings', 'model' => 'LibrarySetting', 'count' => LibrarySetting::count(), 'desc' => 'Parameter aturan sistem'],
                    ['label' => 'Log Impor', 'slug' => 'import-logs', 'model' => 'ImportLog', 'count' => ImportLog::count(), 'desc' => 'Riwayat impor data'],
                    ['label' => 'Log Aktivitas', 'slug' => 'activity-logs', 'model' => 'ActivityLog', 'count' => ActivityLog::count(), 'desc' => 'Audit trail aksi pengguna'],
                ],
            ],
        ];
    }
}
