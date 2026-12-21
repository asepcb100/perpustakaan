<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Models\BookCopy;
use App\Models\BookWriteOff;
use App\Models\BookWriteOffItem;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookWriteOffItemEntryController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-write-off-items',
        ];
    }

    private function formData(): array
    {
        return [
            'writeOffs' => BookWriteOff::orderByDesc('proposed_at')->get(['id', 'document_number', 'proposed_at', 'status']),
            'bookCopies' => BookCopy::with(['book:id,title,isbn', 'shelf:id,code'])
                ->orderBy('inventory_number')
                ->get(['id', 'book_id', 'shelf_id', 'inventory_number', 'barcode', 'condition', 'purchase_price']),
            'conditions' => collect(CopyCondition::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values(),
        ];
    }

    public function index()
    {
        $items = BookWriteOffItem::query()
            ->with(['writeOff:id,document_number,proposed_at,status', 'bookCopy.book:id,title,isbn', 'bookCopy.shelf:id,code'])
            ->latest()
            ->get();

        return view('modules.book-write-off-items.index', array_merge($this->shellData(), [
            'items' => $items,
            'total' => $items->count(),
            'writeOffs' => BookWriteOff::orderByDesc('proposed_at')->get(['id', 'document_number']),
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.book-write-off-items.create', array_merge($this->shellData(), $this->formData(), [
            'item' => new BookWriteOffItem([
                'write_off_id' => $request->query('write_off'),
                'book_copy_id' => $request->query('book_copy'),
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $writeOff = BookWriteOff::findOrFail($data['write_off_id']);
        if (! $writeOff->status->isEditable()) {
            return back()->withInput()->with('error', 'Dokumen penghapusan sudah dikunci.');
        }
        $copy = BookCopy::with('book')->findOrFail($data['book_copy_id']);
        if ($writeOff->items()->where('book_copy_id', $copy->id)->exists()) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar tersebut sudah ada di dokumen ini.']);
        }

        $item = BookWriteOffItem::create([
            'write_off_id' => $writeOff->id,
            'book_copy_id' => $copy->id,
            'condition' => $data['condition'] ?? $copy->condition?->value,
            'book_value' => $data['book_value'] ?? $copy->purchase_price,
            'reason' => $data['reason'] ?? null,
            'note' => $data['note'] ?? null,
        ]);

        $this->syncTotal($writeOff);

        return redirect()->route('book-write-off-items.show', $item)->with('success', 'Item penghapusan berhasil disimpan.');
    }

    public function show(BookWriteOffItem $bookWriteOffItem)
    {
        $bookWriteOffItem->load(['writeOff.proposer', 'writeOff.approver', 'bookCopy.book', 'bookCopy.shelf']);

        return view('modules.book-write-off-items.show', array_merge($this->shellData(), ['item' => $bookWriteOffItem]));
    }

    public function edit(BookWriteOffItem $bookWriteOffItem)
    {
        $bookWriteOffItem->load(['writeOff', 'bookCopy.book']);

        return view('modules.book-write-off-items.edit', array_merge($this->shellData(), $this->formData(), ['item' => $bookWriteOffItem]));
    }

    public function update(Request $request, BookWriteOffItem $bookWriteOffItem)
    {
        $data = $this->validated($request);
        $writeOff = BookWriteOff::findOrFail($data['write_off_id']);
        if (! $writeOff->status->isEditable()) {
            return back()->withInput()->with('error', 'Dokumen penghapusan sudah dikunci.');
        }
        $copy = BookCopy::findOrFail($data['book_copy_id']);
        $duplicate = $writeOff->items()->where('book_copy_id', $copy->id)->where('id', '!=', $bookWriteOffItem->id)->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar tersebut sudah ada di dokumen ini.']);
        }

        $oldWriteOffId = $bookWriteOffItem->write_off_id;
        $bookWriteOffItem->update([
            'write_off_id' => $writeOff->id,
            'book_copy_id' => $copy->id,
            'condition' => $data['condition'] ?? null,
            'book_value' => $data['book_value'] ?? null,
            'reason' => $data['reason'] ?? null,
            'note' => $data['note'] ?? null,
        ]);

        $this->syncTotal($writeOff);
        if ($oldWriteOffId !== $writeOff->id) {
            $old = BookWriteOff::find($oldWriteOffId);
            if ($old) {
                $this->syncTotal($old);
            }
        }

        return redirect()->route('book-write-off-items.show', $bookWriteOffItem)->with('success', 'Item penghapusan berhasil diperbarui.');
    }

    public function destroy(BookWriteOffItem $bookWriteOffItem)
    {
        $writeOff = $bookWriteOffItem->writeOff;
        if ($writeOff && ! $writeOff->status->isEditable()) {
            return redirect()->route('book-write-off-items.index')->with('error', 'Item tidak dapat dihapus karena dokumen penghapusan sudah dikunci.');
        }
        $bookWriteOffItem->delete();
        if ($writeOff) {
            $this->syncTotal($writeOff);
        }

        return redirect()->route('book-write-off-items.index')->with('success', 'Item penghapusan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'write_off_id' => ['required', 'uuid', 'exists:book_write_offs,id'],
            'book_copy_id' => ['required', 'uuid', Rule::exists('book_copies', 'id')->whereNull('deleted_at')],
            'condition' => ['nullable', Rule::enum(CopyCondition::class)],
            'book_value' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'reason' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'write_off_id.required' => 'Dokumen penghapusan wajib dipilih.',
            'write_off_id.exists' => 'Dokumen penghapusan tidak ditemukan.',
            'book_copy_id.required' => 'Eksemplar wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar tidak ditemukan.',
        ]);

        foreach (['condition', 'book_value', 'reason', 'note'] as $key) {
            if (($data[$key] ?? '') === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function syncTotal(BookWriteOff $bookWriteOff): void
    {
        $bookWriteOff->update(['total_value' => (float) $bookWriteOff->items()->sum('book_value')]);
    }
}
