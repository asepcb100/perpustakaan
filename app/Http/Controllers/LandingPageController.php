<?php

namespace App\Http\Controllers;

use App\Models\LibraryHour;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    /**
     * Halaman Home (Beranda).
     */
    public function index()
    {
        $school = $this->getSchoolProfile();
        $structures = $this->getStructures($school);
        $books = $this->getBooks();
        $todayStats = $this->getTodayStats($books);
        $faqs = $this->getFaqs();
        $title = 'Sistem Inventaris Buku - ' . ($school['name'] ?: 'Perpustakaan');

        return view('landing-page.index', compact(
            'title',
            'school',
            'structures',
            'books',
            'todayStats',
            'faqs'
        ));
    }

    /**
     * Halaman Katalog Publik OPAC (Konsep E-Commerce: Kategori Kiri, Buku Kanan).
     */
    public function catalog(Request $request)
    {
        $school = $this->getSchoolProfile();
        $structures = $this->getStructures($school);
        $books = $this->getBooks();
        $title = 'Katalog Buku - ' . ($school['name'] ?: 'Perpustakaan');

        $initialFilters = [
            'q' => (string) $request->query('q', ''),
            'category' => (string) $request->query('category', 'all'),
            'level' => (string) $request->query('level', 'all'),
            'format' => (string) $request->query('format', 'all'),
        ];

        return view('landing-page.catalog', compact(
            'title',
            'school',
            'structures',
            'books',
            'initialFilters'
        ));
    }

    /**
     * Halaman Detail Buku & Rekomendasi Buku.
     */
     public function show(string $id)
    {
        $school = $this->getSchoolProfile();
        $structures = $this->getStructures($school);

        $bookModel = $this->findBookModel($id);

        abort_if(! $bookModel, 404);

        $copies = $bookModel->copies ?? collect();
        $totalCopies = $copies->count();
        $availableCopies = $copies->filter(function ($c) {
            return ($c->loanItems ?? collect())->isEmpty();
        })->count();
        $formatVal = $bookModel->format?->value ?? 'cetak';
        $level = $bookModel->grade_level ?: 'Umum';

        $book = [
            'id' => $bookModel->id,
            'slug' => $bookModel->slug,
            'isbn' => $bookModel->isbn ?? '-',
            'title' => $bookModel->title,
            'edition' => $bookModel->edition ?? '-',
            'author' => $bookModel->author ?: '-',
            'publisher' => $bookModel->publisher?->name ?? '-',
            'year' => $bookModel->year ?? now()->year,
            'category' => $bookModel->category?->name ?? 'Umum',
            'level_badge' => $level,
            'format' => $formatVal,
            'source' => $bookModel->source?->value ?? null,
            'source_label' => $bookModel->source?->label() ?? null,
            'file_url' => $bookModel->file_url,
            'shelf_code' => $bookModel->shelf?->code ?? '-',
            'is_reference' => (bool) $bookModel->is_reference,
            'total_copies' => $totalCopies,
            'available_copies' => $availableCopies,
            'description' => $bookModel->description ?: '-',
            'cover_url' => $bookModel->cover_url ?: ('https://placehold.co/300x400/e2e8f0/475569?text=' . rawurlencode(\Illuminate\Support\Str::limit($bookModel->title, 40))),
            'copies' => $copies->map(function ($c) {
                $isOut = ($c->loanItems ?? collect())->isNotEmpty();

                return [
                    'barcode' => $c->barcode,
                    'status' => $isOut ? 'Dipinjam' : 'Tersedia',
                    'location_label' => $c->location?->label() ?? $c->location?->value ?? '-',
                ];
            })->values()->all(),
        ];

        $books = $this->getBooks();
        $others = collect($books)->reject(fn ($item) => $item['id'] === $bookModel->id);
        $recommendedBooks = $others->sortByDesc(function ($item) use ($book) {
            $score = 0;
            if ($item['category'] === $book['category']) { $score += 2; }
            if ($item['level_badge'] === $book['level_badge']) { $score += 1; }
            if (! empty($item['is_popular'])) { $score += 1; }

            return $score;
        })->take(4)->values()->all();

        $title = $book['title'];
        $metaDescription = \Illuminate\Support\Str::limit(
            trim(strip_tags($book['description'] !== '-' ? $book['description'] : "Buku {$book['title']} oleh {$book['author']} ({$book['publisher']}, {$book['year']}).")),
            155
        );
        $metaImage = $book['cover_url'];
        $metaImageAlt = 'Sampul buku ' . $book['title'];

        return view('landing-page.show', compact(
            'title',
            'metaDescription',
            'metaImage',
            'metaImageAlt',
            'school',
            'structures',
            'book',
            'recommendedBooks'
        ));
    }

    /**
     * Halaman pembaca PDF khusus untuk koleksi digital.
     */
    public function read(string $id)
    {
        $bookModel = $this->findBookModel($id);

        abort_if(! $bookModel, 404);
        abort_if(empty($bookModel->file_url), 404);

        $school = $this->getSchoolProfile();
        $format = $bookModel->format?->value ?? 'cetak';

        $book = [
            'id' => $bookModel->id,
            'slug' => $bookModel->slug,
            'title' => $bookModel->title,
            'edition' => $bookModel->edition ?? '-',
            'author' => $bookModel->author ?: '-',
            'publisher' => $bookModel->publisher?->name ?? '-',
            'year' => $bookModel->year ?? now()->year,
            'category' => $bookModel->category?->name ?? 'Umum',
            'format' => $format,
            'file_url' => $bookModel->file_url,
            'cover_url' => $bookModel->cover_url ?: ('https://placehold.co/300x400/e2e8f0/475569?text=' . rawurlencode(\Illuminate\Support\Str::limit($bookModel->title, 40))),
        ];

        $title = 'Baca PDF - ' . $book['title'];

        return view('landing-page.read', compact('title', 'school', 'book'));
    }

    /**
     * Halaman Profil Sekolah & Struktur Pengelola Perpustakaan.
     */
    public function profile()
    {
        $school = $this->getSchoolProfile();
        $structures = $this->getStructures($school);
        $title = 'Profil - ' . ($school['name'] ?: 'Perpustakaan');

        return view('landing-page.profile', compact(
            'title',
            'school',
            'structures'
        ));
    }

    /**
     * Cari buku berdasarkan ID atau slug beserta relasi yang dibutuhkan.
     */
    private function findBookModel(string $id): ?\App\Models\Book
    {
        return \App\Models\Book::query()
            ->with([
                'category',
                'publisher',
                'shelf',
                'copies' => function ($q) {
                    $q->whereNull('deleted_at')->with(['loanItems' => fn ($liq) => $liq->whereIn('status', [\App\Enums\LoanStatus::Dipinjam, \App\Enums\LoanStatus::Terlambat])]);
                },
            ])
            ->where('id', $id)
            ->orWhere('slug', $id)
            ->first();
    }

    /**
     * Data identitas resmi sekolah (dari tabel school_profiles jika ada).
     */
    private function getSchoolProfile(): array
    {
        $sp = SchoolProfile::first();
        [$hoursWeekday, $hoursFriday, $hoursWeek] = $this->getLibraryHoursDisplay();

        if ($sp) {
            return [
                'name' => $sp->name ?? 'Perpustakaan',
                'short_name' => $sp->name ?? 'Perpustakaan',
                'npsn' => $sp->npsn ?? '-',
                'level' => $sp->level ?? '-',
                'address' => $sp->address ?? '',
                'village' => $sp->village ?? '',
                'district' => $sp->district ?? '',
                'city' => $sp->city ?? '',
                'province' => $sp->province ?? '',
                'postal_code' => $sp->postal_code ?? '',
                'phone' => $sp->phone ?? '-',
                'email' => $sp->email ?? '-',
                'website' => $sp->website ?? '',
                'maps_url' => $sp->maps_url ?? null,
                'logo_url' => $sp->logo_path ? Storage::url($sp->logo_path) : null,
                'library_photo_url' => $sp->library_photo_path ? Storage::url($sp->library_photo_path) : null,
                'headmaster_name' => $sp->principal_name ?? '-',
                'headmaster_nip' => $sp->principal_nip ?? '-',
                'librarian_name' => $sp->head_librarian_name ?? '-',
                'librarian_nip' => $sp->head_librarian_nip ?? '-',
                'hours_weekday' => $hoursWeekday,
                'hours_friday' => $hoursFriday,
                'hours_week' => $hoursWeek,
            ];
        }

        $appName = config('app.name');
        $libraryName = ($appName && $appName !== 'Laravel') ? $appName : 'Perpustakaan';

        return [
            'name' => $libraryName,
            'short_name' => $libraryName,
            'npsn' => '-',
            'level' => '-',
            'address' => '',
            'village' => '',
            'district' => '',
            'city' => '',
            'province' => '',
            'postal_code' => '',
            'phone' => '-',
            'email' => '-',
            'website' => '',
            'maps_url' => null,
            'logo_url' => null,
            'library_photo_url' => null,
            'headmaster_name' => '-',
            'headmaster_nip' => '-',
            'librarian_name' => '-',
            'librarian_nip' => '-',
            'hours_weekday' => $hoursWeekday,
            'hours_friday' => $hoursFriday,
            'hours_week' => $hoursWeek,
        ];
    }

    private function getLibraryHoursDisplay(): array
    {
        $hours = LibraryHour::query()->orderBy('day_of_week')->get()->keyBy('day_of_week');

        $fmt = function (?LibraryHour $h): string {
            if (! $h || $h->is_closed || ! $h->open_time || ! $h->close_time) {
                return 'Tutup';
            }
            $open = substr((string) $h->open_time, 0, 5);
            $close = substr((string) $h->close_time, 0, 5);

            return $open . ' – ' . $close . ' WIB';
        };

        $names = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu'];
        $hoursWeek = [];
        for ($d = 1; $d <= 6; $d++) {
            $h = $hours->get($d);
            $hoursWeek[] = ['label' => $names[$d], 'time' => $fmt($h)];
        }
        $hoursWeek[] = ['label' => $names[0], 'time' => $fmt($hours->get(0))];

        $mon = $hours->get(1);
        $fri = $hours->get(5);
        $monThuSame = $mon && ! $mon->is_closed && $hours->get(2) && ! $hours->get(2)->is_closed && $hours->get(3) && ! $hours->get(3)->is_closed && $hours->get(4) && ! $hours->get(4)->is_closed
            && (string) $mon->open_time === (string) ($hours->get(2)->open_time ?? '')
            && (string) $mon->close_time === (string) ($hours->get(2)->close_time ?? '')
            && (string) $mon->open_time === (string) ($hours->get(3)->open_time ?? '')
            && (string) $mon->close_time === (string) ($hours->get(3)->close_time ?? '')
            && (string) $mon->open_time === (string) ($hours->get(4)->open_time ?? '')
            && (string) $mon->close_time === (string) ($hours->get(4)->close_time ?? '');

        $hoursWeekday = $monThuSame && $mon && ! $mon->is_closed ? $fmt($mon) : 'Beragam (lihat di profil)';
        if ($monThuSame && $mon && $mon->is_closed) {
            $hoursWeekday = 'Tutup';
        }
        $hoursFriday = $fmt($fri);

        return [$hoursWeekday, $hoursFriday, $hoursWeek];
    }

    /**
     * Struktur organisasi pengelola perpustakaan (siap dihubungkan ke tabel school_structures).
     */
    private function getStructures(array $school): array
    {
        return [
            [
                'position_role' => 'penanggung_jawab',
                'position_title' => 'Penanggung Jawab (Kepala Sekolah)',
                'person_name' => $school['headmaster_name'],
                'nip' => $school['headmaster_nip'],
                'education' => 'S2 Manajemen Pendidikan',
                'sort_order' => 1,
            ],
            [
                'position_role' => 'kepala_perpustakaan',
                'position_title' => 'Kepala Perpustakaan',
                'person_name' => $school['librarian_name'],
                'nip' => $school['librarian_nip'],
                'education' => 'S1 Ilmu Perpustakaan',
                'sort_order' => 2,
            ],
            [
                'position_role' => 'layanan_teknis',
                'position_title' => 'Koordinator Layanan Teknis',
                'person_name' => 'Petugas Layanan Teknis',
                'nip' => '-',
                'education' => 'S1 Perpustakaan',
                'sort_order' => 3,
            ],
            [
                'position_role' => 'layanan_pemustaka',
                'position_title' => 'Koordinator Layanan Pemustaka & Sirkulasi',
                'person_name' => 'Petugas Sirkulasi',
                'nip' => '-',
                'education' => 'D3 Perpustakaan',
                'sort_order' => 4,
            ],
        ];
    }

    /**
     * Statistik kunjungan & peminjaman hari ini (siap dihubungkan ke tabel visits & loans).
     */
    private function getTodayStats(array $books): array
    {
        $totalCopies = array_sum(array_column($books, 'total_copies'));
        $availableCopies = array_sum(array_column($books, 'available_copies'));
        $digitalTitles = count(array_filter($books, fn ($b) => $b['format'] !== 'cetak'));

        return [
            'visits_today' => 48,
            'loans_today' => 17,
            'total_titles' => count($books),
            'total_copies' => $totalCopies,
            'available_copies' => $availableCopies,
            'digital_titles' => $digitalTitles,
        ];
    }

    /**
     * Daftar pertanyaan umum (FAQ).
     */
    private function getFaqs(): array
    {
        return [
            [
                'question' => 'Bagaimana cara mengecek ketersediaan buku di perpustakaan?',
                'answer' => 'Buka menu Katalog lalu ketikkan judul buku, nama penulis, atau ISBN pada kolom pencarian. Status ketersediaan dan lokasi rak akan langsung tampil tanpa perlu login.',
            ],
            [
                'question' => 'Apakah siswa dapat meminjam buku cetak secara langsung?',
                'answer' => 'Ya, siswa dapat meminjam buku cetak yang berstatus Tersedia dengan mendatangi meja layanan perpustakaan sesuai jam operasional menggunakan kartu anggota/kartu pelajar.',
            ],
            [
                'question' => 'Apa perbedaan buku bertanda Referensi dan buku reguler?',
                'answer' => 'Buku bertanda Referensi (seperti Kamus atau Ensiklopedia) hanya dapat dibaca di ruang perpustakaan dan tidak dapat dipinjam pulang agar selalu tersedia bagi seluruh pengunjung.',
            ],
            [
                'question' => 'Bagaimana cara mengakses buku digital (PDF & Audio SIBI)?',
                'answer' => 'Pilih filter Digital (PDF / Audio) di halaman Katalog atau klik buku berlabel PDF / AUDIO untuk melihat detail dan informasi akses koleksi digitalnya.',
            ],
        ];
    }

    /**
     * Koleksi buku dari database (model Books).
     */
    private function getBooks(): array
    {
        $popularIds = \App\Models\LoanItem::query()
            ->selectRaw('book_copies.book_id, COUNT(loan_items.id) as loan_count')
            ->join('book_copies', 'book_copies.id', '=', 'loan_items.book_copy_id')
            ->whereNull('book_copies.deleted_at')
            ->groupBy('book_copies.book_id')
            ->orderByDesc('loan_count')
            ->limit(8)
            ->pluck('loan_count', 'book_id');

        $popularBookIds = $popularIds->keys()->all();

        $query = \App\Models\Book::query()->with([
            'category',
            'publisher',
            'shelf',
            'copies' => function ($q) {
                $q->whereNull('deleted_at')->with(['loanItems' => fn ($liq) => $liq->whereIn('status', [\App\Enums\LoanStatus::Dipinjam, \App\Enums\LoanStatus::Terlambat])]);
            },
        ]);

        if (! empty($popularBookIds)) {
            $query->where(function ($q) use ($popularBookIds) {
                $q->latest('created_at')->limit(200)->orWhereIn('id', $popularBookIds);
            });
        } else {
            $query->latest('created_at')->limit(200);
        }

        $books = $query->limit(220)->get();

        return $books->map(function ($b) use ($popularIds) {
            $copies = $b->copies ?? collect();
            $totalCopies = $copies->count();
            $availableCopies = $copies->filter(function ($c) {
                return ($c->loanItems ?? collect())->isEmpty();
            })->count();
            $formatVal = $b->format?->value ?? 'cetak';
            $level = $b->grade_level ?: 'Umum';

            return [
                'id' => $b->id,
                'slug' => $b->slug,
                'isbn' => $b->isbn ?? '-',
                'title' => $b->title,
                'edition' => $b->edition ?? '-',
                'author' => $b->author ?: '-',
                'publisher' => $b->publisher?->name ?? '-',
                'year' => $b->year ?? now()->year,
                'category' => $b->category?->name ?? 'Umum',
                'level_badge' => $level,
                'format' => $formatVal,
                'shelf_code' => $b->shelf?->code ?? '-',
                'is_reference' => (bool) $b->is_reference,
                'is_popular' => $popularIds->has($b->id),
                'total_copies' => $totalCopies,
                'available_copies' => $availableCopies,
                'backdrop_color' => 'bg-[#EDE3DF]',
                'description' => $b->description ?: '-',
                'cover_url' => $b->cover_url ?: ('https://placehold.co/320x430/1E3A5F/ffffff?text=' . rawurlencode(\Illuminate\Support\Str::limit($b->title, 30))),
                'copies' => $copies->take(5)->map(function ($c) {
                    $isOut = ($c->loanItems ?? collect())->isNotEmpty();

                    return [
                        'barcode' => $c->barcode,
                        'status' => $isOut ? 'Dipinjam' : 'Tersedia',
                    ];
                })->values()->all(),
            ];
        })->values()->all();
    }
}
