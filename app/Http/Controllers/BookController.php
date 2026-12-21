<?php

namespace App\Http\Controllers;

use App\Enums\BookFormat;
use App\Enums\BookSource;
use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\LoanStatus;
use App\Enums\MovementType;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\Category;
use App\Models\LoanItem;
use App\Models\Publisher;
use App\Models\Shelf;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'books',
        ];
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'shelves' => Shelf::orderBy('code')->get(),
            'publishers' => Publisher::orderBy('name')->get(),
            'sources' => BookSource::cases(),
            'formats' => BookFormat::cases(),
        ];
    }

    public function index(Request $request)
    {
        $payload = $this->paginatedBooksPayload($request);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($payload);
        }

        return view('modules.books.index', array_merge($this->shellData(), [
            'initialPayload' => $payload,
            'total' => Book::count(),
            'totalCopies' => BookCopy::count(),
            'formats' => BookFormat::cases(),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]));
    }

    private function paginatedBooksPayload(Request $request): array
    {
        $q = trim((string) $request->query('q', ''));
        $format = (string) $request->query('format', '');
        $categoryId = (string) $request->query('category_id', '');
        $sortKey = (string) $request->query('sort', 'created_at');
        $sortDir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = max(5, min(100, (int) $request->query('per_page', 10)));

        $query = Book::query()
            ->with(['category:id,name', 'shelf:id,code', 'publisher:id,name'])
            ->withCount('copies')
            ->withCount([
                'copies as available_copies_count' => fn ($sub) => $sub->where('location', CopyLocation::DiRak),
            ]);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $like = '%'.$q.'%';
                $sub->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('isbn', 'like', $like)
                    ->orWhereHas('publisher', fn ($p) => $p->where('name', 'like', $like))
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))
                    ->orWhereHas('shelf', fn ($s) => $s->where('code', 'like', $like));
            });
        }

        if ($format !== '') {
            $query->where('format', $format);
        }

        if ($categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        match ($sortKey) {
            'title' => $query->orderBy('title', $sortDir),
            'year' => $query->orderBy('year', $sortDir),
            'copies_count' => $query->orderBy('copies_count', $sortDir),
            'format' => $query->orderBy('format', $sortDir),
            default => $query->orderBy('created_at', $sortDir),
        };

        $paginator = $query->paginate($perPage)->withQueryString();

        $bookIds = collect($paginator->items())->pluck('id');
        $lockedIds = BookCopy::query()
            ->whereIn('book_id', $bookIds)
            ->where(function ($q) {
                $q->where('location', CopyLocation::Dipinjam)
                    ->orWhereHas('loanItems');
            })
            ->pluck('book_id')
            ->unique()
            ->flip();

        $rows = collect($paginator->items())->map(function (Book $book) use ($lockedIds) {
            $hasLoanHistory = isset($lockedIds[$book->id]);

            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author ?: 'Tanpa penulis',
                'year' => $book->year ?: '-',
                'publisher' => $book->publisher?->name ?: '-',
                'isbn' => $book->isbn ?: '-',
                'category' => $book->category?->name ?: '-',
                'shelf' => $book->shelf?->code ?: '-',
                'grade_level' => $book->grade_level ?: 'Umum',
                'format' => $book->format->label(),
                'format_value' => $book->format->value,
                'cover_url' => $book->cover_url,
                'copies_count' => (int) $book->copies_count,
                'available_copies' => (int) $book->available_copies_count,
                'is_reference' => (bool) $book->is_reference,
                'has_loan_history' => $hasLoanHistory,
                'edit_url' => route('books.edit', $book),
                'show_url' => route('books.show', $book),
                'delete_url' => route('books.destroy', $book),
            ];
        })->values()->all();

        return [
            'rows' => $rows,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ];
    }

    public function create()
    {
        return view('modules.books.create', array_merge($this->shellData(), $this->formData(), [
            'book' => new Book(['source' => BookSource::Lokal, 'format' => BookFormat::Cetak, 'language' => 'Indonesia']),
        ]));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'shelf', 'publisher']);

        $copies = $book->copies()->with('shelf')->orderBy('inventory_number')->get();

        $stats = [
            'total' => $copies->count(),
            'available' => $copies->filter(fn ($copy) => $copy->location === CopyLocation::DiRak)->count(),
            'borrowed' => $copies->filter(fn ($copy) => $copy->location === CopyLocation::Dipinjam)->count(),
            'damaged' => $copies->filter(fn ($copy) => $copy->condition === CopyCondition::Rusak)->count(),
        ];

        $controlEntries = $this->buildControlEntries($book, $copies);

        return view('modules.books.show', array_merge($this->shellData(), [
            'book' => $book,
            'copies' => $copies,
            'stats' => $stats,
            'controlEntries' => $controlEntries,
            'shelves' => Shelf::orderBy('code')->get(['id', 'code', 'name']),
            'conditions' => CopyCondition::cases(),
        ]));
    }

    private function buildControlEntries(Book $book, $copies): array
    {
        $copyIds = $copies->pluck('id')->all();
        if (empty($copyIds)) {
            return [];
        }

        $entries = collect();

        $movements = BookMovement::query()
            ->whereIn('book_copy_id', $copyIds)
            ->with(['bookCopy:id,inventory_number', 'user:id,name', 'loanItem.loan.member:id,name,member_no'])
            ->get();

        $movementLoanKeys = [];
        $hasEntryMovementCopyIds = [];

        foreach ($movements as $mv) {
            $type = $mv->movement_type;
            $typeValue = $type?->value ?? 'lainnya';

            if ($mv->loan_item_id) {
                $movementLoanKeys[$mv->loan_item_id.'|'.$typeValue] = true;
            }
            if ($type === MovementType::Masuk) {
                $hasEntryMovementCopyIds[$mv->book_copy_id] = true;
            }

            [$group, $label, $badgeClass] = match ($type) {
                MovementType::Masuk => ['masuk', 'Buku Masuk', 'bg-[#E7F5F0] text-[#23866F]'],
                MovementType::Dipinjam => ['pinjam', 'Dipinjam', 'bg-[#E8EEFB] text-[#2f5fb3]'],
                MovementType::Dikembalikan, MovementType::KembaliKeRak => ['kembali', 'Dikembalikan', 'bg-[#e9f7ee] text-[#1e7a3d]'],
                MovementType::Perpanjangan => ['pinjam', 'Perpanjangan', 'bg-[#eef4ff] text-[#3056a0]'],
                MovementType::Rusak, MovementType::Perbaikan => ['lainnya', ucfirst(str_replace('_', ' ', $typeValue)), 'bg-[#FEF3D6] text-[#8a5a10]'],
                MovementType::Hilang, MovementType::Dihapus, MovementType::UsulanHapus => ['lainnya', ucfirst(str_replace('_', ' ', $typeValue)), 'bg-[#fdf2f1] text-[#c0392b]'],
                default => ['lainnya', ucfirst(str_replace('_', ' ', $typeValue)), 'bg-gray-100 text-gray-700'],
            };

            $member = $mv->loanItem?->loan?->member;
            $detail = $member ? $member->name.($member->member_no ? ' ('.$member->member_no.')' : '') : '';
            if ($mv->notes) {
                $detail = $detail !== '' ? $detail.' — '.$mv->notes : $mv->notes;
            } elseif ($detail === '' && $mv->from_location && $mv->to_location) {
                $detail = str_replace('_', ' ', $mv->from_location).' → '.str_replace('_', ' ', $mv->to_location);
            }

            $dt = $mv->occurred_at ?? $mv->created_at;
            $entries->push([
                'id' => 'mv-'.$mv->id,
                'timestamp' => $dt?->timestamp ?? 0,
                'date_label' => $dt?->translatedFormat('d M Y') ?? '-',
                'time_label' => $dt?->format('H:i') ?? '',
                'group' => $group,
                'type_label' => $label,
                'badge_class' => $badgeClass,
                'inventory_number' => $mv->bookCopy?->inventory_number ?? '-',
                'detail' => $detail ?: '-',
                'officer' => $mv->user?->name ?? '-',
                'search' => mb_strtolower(implode(' ', array_filter([
                    $label,
                    $mv->bookCopy?->inventory_number,
                    $detail,
                    $mv->user?->name,
                ]))),
            ]);
        }

        $loanItems = LoanItem::query()
            ->whereIn('book_copy_id', $copyIds)
            ->with(['bookCopy:id,inventory_number', 'loan.member:id,name,member_no', 'loan.user:id,name', 'returnedBy:id,name'])
            ->get();

        foreach ($loanItems as $item) {
            $memberName = $item->loan?->member?->name ?? '-';
            $memberNo = $item->loan?->member?->member_no ? ' ('.$item->loan->member->member_no.')' : '';
            $inv = $item->bookCopy?->inventory_number ?? '-';

            if (! isset($movementLoanKeys[$item->id.'|dipinjam'])) {
                $dt = $item->loan?->loan_date ?? $item->created_at;
                $dueNote = $item->due_date ? 'Jatuh tempo '.$item->due_date->translatedFormat('d M Y') : '';
                $detail = $memberName.$memberNo.($dueNote ? ' · '.$dueNote : '');
                $entries->push([
                    'id' => 'loan-'.$item->id,
                    'timestamp' => $dt?->timestamp ?? 0,
                    'date_label' => $dt?->translatedFormat('d M Y') ?? '-',
                    'time_label' => $item->created_at?->format('H:i') ?? '',
                    'group' => 'pinjam',
                    'type_label' => 'Dipinjam',
                    'badge_class' => 'bg-[#E8EEFB] text-[#2f5fb3]',
                    'inventory_number' => $inv,
                    'detail' => $detail,
                    'officer' => $item->loan?->user?->name ?? '-',
                    'search' => mb_strtolower(implode(' ', ['Dipinjam', $inv, $detail, $item->loan?->user?->name])),
                ]);
            }

            if ($item->returned_at && ! isset($movementLoanKeys[$item->id.'|dikembalikan']) && ! isset($movementLoanKeys[$item->id.'|hilang'])) {
                $isLost = $item->status === LoanStatus::Hilang;
                $label = $isLost ? 'Hilang' : 'Dikembalikan';
                $badge = $isLost ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#e9f7ee] text-[#1e7a3d]';
                $cond = $item->return_condition ? ' · Kondisi: '.ucfirst($item->return_condition) : '';
                $detail = $memberName.$memberNo.$cond.($item->adjust_note ? ' — '.$item->adjust_note : '');
                $entries->push([
                    'id' => 'ret-'.$item->id,
                    'timestamp' => $item->returned_at->timestamp,
                    'date_label' => $item->returned_at->translatedFormat('d M Y'),
                    'time_label' => '',
                    'group' => $isLost ? 'lainnya' : 'kembali',
                    'type_label' => $label,
                    'badge_class' => $badge,
                    'inventory_number' => $inv,
                    'detail' => $detail,
                    'officer' => $item->returnedBy?->name ?? '-',
                    'search' => mb_strtolower(implode(' ', [$label, $inv, $detail, $item->returnedBy?->name])),
                ]);
            }
        }

        foreach ($copies as $copy) {
            if (isset($hasEntryMovementCopyIds[$copy->id])) {
                continue;
            }
            $dt = $copy->received_at ?? $copy->created_at;
            $acq = $copy->acquisition_type ? ucfirst($copy->acquisition_type) : ($book->source?->label() ?? 'Masuk');
            $detail = 'Perolehan: '.$acq.($copy->donor_name ? ' ('.$copy->donor_name.')' : '');
            $entries->push([
                'id' => 'in-'.$copy->id,
                'timestamp' => $dt?->timestamp ?? 0,
                'date_label' => $dt?->translatedFormat('d M Y') ?? '-',
                'time_label' => $copy->created_at?->format('H:i') ?? '',
                'group' => 'masuk',
                'type_label' => 'Buku Masuk',
                'badge_class' => 'bg-[#E7F5F0] text-[#23866F]',
                'inventory_number' => $copy->inventory_number ?? '-',
                'detail' => $detail,
                'officer' => '-',
                'search' => mb_strtolower(implode(' ', ['Buku Masuk', $copy->inventory_number, $detail])),
            ]);
        }

        return $entries->sortByDesc('timestamp')->values()->all();
    }

    public function storeCopies(Request $request, Book $book)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'shelf_id' => ['nullable', 'uuid', 'exists:shelves,id'],
            'condition' => ['nullable', Rule::enum(CopyCondition::class)],
        ], [
            'quantity.required' => 'Jumlah eksemplar wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1 eksemplar.',
            'quantity.max' => 'Maksimal 500 eksemplar sekali tambah.',
            'shelf_id.exists' => 'Rak tidak ditemukan.',
        ]);

        $quantity = (int) $data['quantity'];
        $shelfId = ($data['shelf_id'] ?? '') !== '' ? $data['shelf_id'] : $book->shelf_id;
        $condition = ($data['condition'] ?? '') !== '' ? CopyCondition::from($data['condition']) : CopyCondition::Baik;
        $acquisitionType = $book->source?->value ?? 'pembelian';

        DB::transaction(function () use ($book, $quantity, $shelfId, $condition, $acquisitionType) {
            $year = now()->year;
            $sequence = BookCopy::withTrashed()->whereYear('created_at', $year)->count() + 1;

            for ($i = 0; $i < $quantity; $i++) {
                do {
                    $inventoryNumber = sprintf('INV-%d-%04d', $year, $sequence);
                    $sequence++;
                } while (BookCopy::withTrashed()->where('inventory_number', $inventoryNumber)->exists());

                do {
                    $barcode = 'BK-'.strtoupper(Str::random(10));
                } while (BookCopy::withTrashed()->where('barcode', $barcode)->exists());

                do {
                    $qrToken = Str::random(40);
                } while (BookCopy::withTrashed()->where('qr_token', $qrToken)->exists());

                $createdCopy = BookCopy::create([
                    'book_id' => $book->id,
                    'inventory_number' => $inventoryNumber,
                    'barcode' => $barcode,
                    'qr_token' => $qrToken,
                    'acquisition_type' => $acquisitionType,
                    'received_at' => now()->toDateString(),
                    'shelf_id' => $shelfId,
                    'condition' => $condition,
                    'location' => CopyLocation::DiRak,
                ]);

                BookMovement::create([
                    'book_copy_id' => $createdCopy->id,
                    'user_id' => auth()->id(),
                    'movement_type' => MovementType::Masuk,
                    'from_location' => null,
                    'to_location' => CopyLocation::DiRak->value,
                    'from_condition' => null,
                    'to_condition' => $condition->value,
                    'notes' => 'Penambahan eksemplar baru ('.$acquisitionType.')',
                    'occurred_at' => now(),
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('books.show', $book)
            ->with('success', $quantity.' eksemplar berhasil ditambahkan (inventaris, barcode & QR code otomatis dibuat).');
    }

    public function destroyCopies(Request $request, Book $book)
    {
        $data = $request->validate([
            'copy_ids' => ['required', 'array', 'min:1'],
            'copy_ids.*' => ['required', 'uuid'],
        ], [
            'copy_ids.required' => 'Pilih minimal satu eksemplar untuk dihapus.',
            'copy_ids.min' => 'Pilih minimal satu eksemplar untuk dihapus.',
        ]);

        $copies = $book->copies()->whereIn('id', $data['copy_ids'])->get();
        $deletedCount = 0;
        $skippedCount = 0;

        foreach ($copies as $copy) {
            if ($copy->location === CopyLocation::Dipinjam || $copy->loanItems()->exists()) {
                $skippedCount++;

                continue;
            }
            $copy->delete();
            $deletedCount++;
        }

        if ($deletedCount === 0) {
            return redirect()
                ->route('books.show', $book)
                ->with('error', 'Eksemplar yang dipilih tidak dapat dihapus karena sedang dipinjam atau memiliki riwayat peminjaman.');
        }

        $message = $deletedCount.' eksemplar berhasil dihapus.';
        if ($skippedCount > 0) {
            $message .= ' '.$skippedCount.' eksemplar dilewati karena sedang dipinjam atau memiliki riwayat peminjaman.';
        }

        return redirect()->route('books.show', $book)->with('success', $message);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $data['cover_url'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('book_file')) {
            $data['file_url'] = $request->file('book_file')->store('books', 'public');
        }

        $data['slug'] = Book::makeUniqueSlug($data['title']);

        Book::create($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil disimpan.');
    }

    public function edit(Book $book)
    {
        return view('modules.books.edit', array_merge($this->shellData(), $this->formData(), [
            'book' => $book,
        ]));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);
        $oldCover = $book->getRawOriginal('cover_url');
        $oldFile = $book->getRawOriginal('file_url');

        if ($request->hasFile('cover')) {
            $data['cover_url'] = $request->file('cover')->store('covers', 'public');
            $this->deleteCoverFile($oldCover);
        } elseif ($request->boolean('remove_cover')) {
            $data['cover_url'] = null;
            $this->deleteCoverFile($oldCover);
        }

        if ($request->hasFile('book_file')) {
            $data['file_url'] = $request->file('book_file')->store('books', 'public');
            $this->deleteBookFile($oldFile);
        } elseif ($request->boolean('remove_file')) {
            $data['file_url'] = null;
            $this->deleteBookFile($oldFile);
        }

        if (($book->slug === null || $book->slug === '') || $book->title !== $data['title']) {
            $data['slug'] = Book::makeUniqueSlug($data['title'], $book->id);
        }

        $book->update($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $locked = $book->copies()
            ->where(function ($q) {
                $q->where('location', CopyLocation::Dipinjam)
                    ->orWhereHas('loanItems');
            })
            ->exists();

        if ($locked) {
            return redirect()
                ->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman atau sedang dipinjam.');
        }

        \DB::transaction(function () use ($book) {
            $copyIds = $book->copies()->pluck('id');
            if ($copyIds->isNotEmpty()) {
                BookMovement::whereIn('book_copy_id', $copyIds)->delete();
                $book->copies()->delete();
            }
            $this->deleteCoverFile($book->getRawOriginal('cover_url'));
            $this->deleteBookFile($book->getRawOriginal('file_url'));
            $book->delete();
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['uuid'],
        ], [
            'ids.required' => 'Pilih minimal satu buku.',
            'ids.min' => 'Pilih minimal satu buku.',
        ]);

        $books = Book::query()->whereIn('id', $data['ids'])->get();
        $deleted = 0;
        $skipped = 0;

        foreach ($books as $book) {
            $locked = $book->copies()
                ->where(function ($q) {
                    $q->where('location', CopyLocation::Dipinjam)
                        ->orWhereHas('loanItems');
                })
                ->exists();

            if ($locked) {
                $skipped++;

                continue;
            }

            \DB::transaction(function () use ($book) {
                $copyIds = $book->copies()->pluck('id');
                if ($copyIds->isNotEmpty()) {
                    BookMovement::whereIn('book_copy_id', $copyIds)->delete();
                    $book->copies()->delete();
                }
                $this->deleteCoverFile($book->getRawOriginal('cover_url'));
                $this->deleteBookFile($book->getRawOriginal('file_url'));
                $book->delete();
            });
            $deleted++;
        }

        if ($deleted === 0) {
            return redirect()->route('books.index')->with('error', 'Tidak ada buku yang dihapus. Buku dengan riwayat peminjaman atau sedang dipinjam tidak bisa dihapus.');
        }

        $message = $deleted.' buku berhasil dihapus.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' buku dilewati karena memiliki riwayat peminjaman atau sedang dipinjam.';
        }

        return redirect()->route('books.index')->with('success', $message);
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'shelf_id' => ['nullable', 'uuid', 'exists:shelves,id'],
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:30', Rule::unique(Book::class)->ignore($book?->id)],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher_id' => ['nullable', 'uuid', 'exists:publishers,id'],
            'place_of_publication' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'edition' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:100'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'classification_code' => ['nullable', 'string', 'max:50'],
            'source' => ['required', Rule::enum(BookSource::class)],
            'format' => ['required', Rule::enum(BookFormat::class)],
            'grade_level' => ['nullable', 'string', 'max:100'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover' => ['nullable', 'boolean'],
            'book_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'remove_file' => ['nullable', 'boolean'],
            'file_url' => ['nullable', 'string', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'is_reference' => ['boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'isbn.unique' => 'ISBN sudah digunakan oleh buku lain.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'shelf_id.exists' => 'Rak tidak ditemukan.',
            'publisher_id.exists' => 'Penerbit tidak ditemukan.',
            'source.required' => 'Sumber buku wajib dipilih.',
            'format.required' => 'Format buku wajib dipilih.',
            'year.integer' => 'Tahun harus berupa angka.',
            'pages.integer' => 'Jumlah halaman harus berupa angka.',
            'price.numeric' => 'Harga harus berupa angka.',
            'cover.image' => 'Sampul harus berupa gambar.',
            'cover.mimes' => 'Format sampul harus JPG, PNG, atau WebP.',
            'cover.max' => 'Ukuran sampul maksimal 4 MB.',
            'book_file.file' => 'Unggahan berkas buku gagal. Pastikan berkas berupa PDF dan ukurannya maksimal 20 MB.',
            'book_file.mimes' => 'Berkas buku harus berupa PDF.',
            'book_file.max' => 'Ukuran berkas buku maksimal 20 MB.',
        ]);

        unset($data['remove_cover'], $data['book_file'], $data['remove_file']);
        $data['is_reference'] = $request->boolean('is_reference');

        foreach (['isbn', 'price', 'year', 'pages'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function deleteCoverFile(?string $path): void
    {
        if (! $path || preg_match('#^(https?://|/)#i', $path)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    private function deleteBookFile(?string $path): void
    {
        if (! $path || preg_match('#^(https?://|/)#i', $path)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
