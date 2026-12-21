<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\MovementType;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\FundingSource;
use App\Models\Shelf;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookCopyController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-copies',
        ];
    }

    private function formData(): array
    {
        return [
            'books' => Book::orderBy('title')->get(['id', 'title', 'author']),
            'shelves' => Shelf::orderBy('code')->get(),
            'fundingSources' => FundingSource::orderBy('name')->get(),
            'conditions' => CopyCondition::cases(),
            'locations' => CopyLocation::cases(),
            'acquisitionTypes' => ['pembelian', 'hibah', 'transfer', 'tukar', 'lainnya'],
        ];
    }

    public function index()
    {
        $copies = BookCopy::query()
            ->with(['book', 'shelf', 'fundingSource'])
            ->latest()
            ->get();

        return view('modules.book-copies.index', array_merge($this->shellData(), [
            'copies' => $copies,
            'total' => $copies->count(),
            'available' => $copies->filter(fn ($copy) => $copy->location === CopyLocation::DiRak)->count(),
            'borrowed' => $copies->filter(fn ($copy) => $copy->location === CopyLocation::Dipinjam)->count(),
            'locations' => CopyLocation::cases(),
        ]));
    }

    public function create()
    {
        return view('modules.book-copies.create', array_merge($this->shellData(), $this->formData(), [
            'copy' => new BookCopy([
                'acquisition_type' => 'pembelian',
                'condition' => CopyCondition::Baik,
                'location' => CopyLocation::DiRak,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if (blank($data['inventory_number'] ?? null)) {
            $data['inventory_number'] = $this->nextInventoryNumber();
        }

        if (blank($data['barcode'] ?? null)) {
            $data['barcode'] = $this->nextBarcode();
        }

        $data['qr_token'] = $this->nextQrToken();

        $copy = BookCopy::create($data);

        BookMovement::create([
            'book_copy_id' => $copy->id,
            'user_id' => auth()->id(),
            'movement_type' => MovementType::Masuk,
            'from_location' => null,
            'to_location' => $copy->location?->value ?? CopyLocation::DiRak->value,
            'from_condition' => null,
            'to_condition' => $copy->condition?->value ?? CopyCondition::Baik->value,
            'notes' => 'Eksemplar baru ditambahkan ('.($copy->acquisition_type ?: 'pembelian').').',
            'occurred_at' => now(),
            'created_at' => now(),
        ]);

        return redirect()
            ->route('book-copies.index')
            ->with('success', 'Eksemplar buku berhasil disimpan.');
    }

    public function edit(BookCopy $bookCopy)
    {
        return view('modules.book-copies.edit', array_merge($this->shellData(), $this->formData(), [
            'copy' => $bookCopy,
        ]));
    }

    public function update(Request $request, BookCopy $bookCopy)
    {
        $data = $this->validated($request, $bookCopy);

        if (blank($data['inventory_number'] ?? null)) {
            $data['inventory_number'] = $bookCopy->inventory_number ?: $this->nextInventoryNumber();
        }

        if (blank($data['barcode'] ?? null)) {
            $data['barcode'] = $bookCopy->barcode ?: $this->nextBarcode();
        }

        $bookCopy->update($data);

        return redirect()
            ->route('book-copies.index')
            ->with('success', 'Eksemplar buku berhasil diperbarui.');
    }

    public function destroy(Request $request, BookCopy $bookCopy)
    {
        $redirectRoute = $request->input('redirect_to') === 'book' && $bookCopy->book_id
            ? route('books.show', $bookCopy->book_id)
            : route('book-copies.index');

        if ($bookCopy->location === CopyLocation::Dipinjam || $bookCopy->loanItems()->exists()) {
            return redirect($redirectRoute)
                ->with('error', 'Eksemplar sedang dipinjam atau memiliki riwayat peminjaman sehingga tidak dapat dihapus.');
        }

        $bookCopy->delete();

        return redirect($redirectRoute)
            ->with('success', 'Eksemplar buku berhasil dihapus.');
    }

    private function validated(Request $request, ?BookCopy $copy = null): array
    {
        $data = $request->validate([
            'book_id' => ['required', 'uuid', 'exists:books,id'],
            'inventory_number' => ['nullable', 'string', 'max:60', Rule::unique(BookCopy::class)->ignore($copy?->id)],
            'barcode' => ['nullable', 'string', 'max:60', Rule::unique(BookCopy::class)->ignore($copy?->id)],
            'acquisition_type' => ['required', 'string', 'max:50'],
            'received_at' => ['nullable', 'date'],
            'purchase_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'funding_source_id' => ['nullable', 'uuid', 'exists:funding_sources,id'],
            'donor_name' => ['nullable', 'string', 'max:255'],
            'shelf_id' => ['nullable', 'uuid', 'exists:shelves,id'],
            'condition' => ['required', Rule::enum(CopyCondition::class)],
            'location' => ['required', Rule::enum(CopyLocation::class)],
            'label_printed_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ], [
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku tidak ditemukan.',
            'inventory_number.unique' => 'Nomor inventaris sudah digunakan.',
            'barcode.unique' => 'Barcode sudah digunakan.',
            'acquisition_type.required' => 'Jenis perolehan wajib dipilih.',
            'condition.required' => 'Kondisi wajib dipilih.',
            'location.required' => 'Lokasi wajib dipilih.',
            'funding_source_id.exists' => 'Sumber dana tidak ditemukan.',
        ]);

        foreach (['received_at', 'purchase_year', 'purchase_price', 'label_printed_at', 'inventory_number', 'barcode', 'funding_source_id', 'shelf_id', 'donor_name', 'notes'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function nextInventoryNumber(): string
    {
        $year = now()->year;
        $sequence = BookCopy::withTrashed()->whereYear('created_at', $year)->count() + 1;

        do {
            $number = sprintf('INV-%d-%04d', $year, $sequence);
            $sequence++;
        } while (BookCopy::withTrashed()->where('inventory_number', $number)->exists());

        return $number;
    }

    private function nextBarcode(): string
    {
        do {
            $barcode = 'BK-'.strtoupper(Str::random(10));
        } while (BookCopy::withTrashed()->where('barcode', $barcode)->exists());

        return $barcode;
    }

    private function nextQrToken(): string
    {
        do {
            $token = Str::random(40);
        } while (BookCopy::withTrashed()->where('qr_token', $token)->exists());

        return $token;
    }
}
