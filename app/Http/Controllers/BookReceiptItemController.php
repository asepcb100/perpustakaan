<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReceipt;
use App\Models\BookReceiptItem;
use App\Models\ProcurementRequestItem;
use App\Models\Shelf;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookReceiptItemController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-receipt-items',
        ];
    }

    private function formData(): array
    {
        return [
            'receipts' => BookReceipt::latest()->get(['id', 'receipt_number', 'received_at', 'source']),
            'books' => Book::with('publisher')->orderBy('title')->get(['id', 'title', 'author', 'isbn', 'publisher_id']),
            'shelves' => Shelf::orderBy('code')->get(['id', 'code', 'name']),
            'requestItems' => ProcurementRequestItem::with('request:id,number,title')->latest()->get(['id', 'request_id', 'title', 'qty_requested']),
        ];
    }

    public function index()
    {
        $items = BookReceiptItem::query()
            ->with(['receipt:id,receipt_number,received_at', 'book:id,title,isbn', 'shelf:id,code', 'requestItem.request:id,number'])
            ->latest()
            ->get();

        return view('modules.book-receipt-items.index', array_merge($this->shellData(), [
            'items' => $items,
            'total' => $items->count(),
            'receipts' => BookReceipt::orderByDesc('received_at')->get(['id', 'receipt_number']),
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.book-receipt-items.create', array_merge($this->shellData(), $this->formData(), [
            'item' => new BookReceiptItem([
                'receipt_id' => $request->query('receipt'),
                'request_item_id' => $request->query('request_item'),
                'qty_good' => 1,
                'qty_damaged' => 0,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $item = BookReceiptItem::create($this->validated($request));

        return redirect()
            ->route('book-receipts.show', $item->receipt_id)
            ->with('success', 'Item penerimaan berhasil disimpan.');
    }

    public function show(BookReceiptItem $bookReceiptItem)
    {
        $bookReceiptItem->load(['receipt.fundingSource', 'receipt.receiver', 'book', 'shelf', 'requestItem.request']);

        return view('modules.book-receipt-items.show', array_merge($this->shellData(), [
            'item' => $bookReceiptItem,
        ]));
    }

    public function edit(BookReceiptItem $bookReceiptItem)
    {
        $bookReceiptItem->load(['receipt', 'book', 'shelf', 'requestItem']);

        return view('modules.book-receipt-items.edit', array_merge($this->shellData(), $this->formData(), [
            'item' => $bookReceiptItem,
        ]));
    }

    public function update(Request $request, BookReceiptItem $bookReceiptItem)
    {
        $bookReceiptItem->update($this->validated($request));

        return redirect()
            ->route('book-receipts.show', $bookReceiptItem->receipt_id)
            ->with('success', 'Item penerimaan berhasil diperbarui.');
    }

    public function destroy(BookReceiptItem $bookReceiptItem)
    {
        $receiptId = $bookReceiptItem->receipt_id;
        $bookReceiptItem->delete();

        return redirect()
            ->route('book-receipts.show', $receiptId)
            ->with('success', 'Item penerimaan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'receipt_id' => ['required', 'uuid', 'exists:book_receipts,id'],
            'book_id' => ['required', 'uuid', 'exists:books,id'],
            'request_item_id' => ['nullable', 'uuid', 'exists:procurement_request_items,id'],
            'qty_good' => ['required', 'integer', 'min:0', 'max:100000'],
            'qty_damaged' => ['required', 'integer', 'min:0', 'max:100000'],
            'unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'shelf_id' => ['nullable', 'uuid', 'exists:shelves,id'],
        ], [
            'receipt_id.required' => 'Penerimaan induk wajib dipilih.',
            'receipt_id.exists' => 'Penerimaan induk tidak ditemukan.',
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku tidak ditemukan.',
            'request_item_id.exists' => 'Item permintaan tidak ditemukan.',
            'qty_good.required' => 'Jumlah baik wajib diisi.',
            'qty_good.integer' => 'Jumlah baik harus berupa angka bulat.',
            'qty_good.min' => 'Jumlah baik minimal 0.',
            'qty_damaged.required' => 'Jumlah rusak wajib diisi.',
            'qty_damaged.integer' => 'Jumlah rusak harus berupa angka bulat.',
            'qty_damaged.min' => 'Jumlah rusak minimal 0.',
            'unit_price.numeric' => 'Harga satuan harus berupa angka.',
            'shelf_id.exists' => 'Rak tidak ditemukan.',
        ]);

        foreach (['request_item_id', 'unit_price', 'shelf_id'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        if (($data['qty_good'] + $data['qty_damaged']) < 1) {
            throw ValidationException::withMessages([
                'qty_good' => 'Minimal ada 1 eksemplar (baik atau rusak).',
            ]);
        }

        return $data;
    }
}
