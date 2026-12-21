<?php

namespace App\Http\Controllers;

use App\Models\BookReceipt;
use App\Models\FundingSource;
use App\Models\User;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookReceiptController extends Controller
{
    private const SOURCES = ['pembelian', 'hibah', 'donasi', 'transfer', 'tukar', 'lainnya'];

    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-receipts',
        ];
    }

    private function formData(): array
    {
        return [
            'users' => User::orderBy('name')->get(),
            'fundingSources' => FundingSource::orderBy('name')->get(),
            'sources' => self::SOURCES,
        ];
    }

    public function index()
    {
        $receipts = BookReceipt::query()
            ->with(['fundingSource', 'receiver'])
            ->withCount('items')
            ->withSum('items', 'qty_good')
            ->withSum('items', 'qty_damaged')
            ->latest()
            ->get();

        return view('modules.book-receipts.index', array_merge($this->shellData(), [
            'receipts' => $receipts,
            'total' => $receipts->count(),
            'sources' => self::SOURCES,
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.book-receipts.create', array_merge($this->shellData(), $this->formData(), [
            'receipt' => new BookReceipt([
                'receipt_number' => $this->nextNumber(),
                'received_at' => now()->toDateString(),
                'source' => 'pembelian',
                'received_by' => $request->user()->id,
            ]),
        ]));
    }

    public function show(BookReceipt $bookReceipt)
    {
        $bookReceipt->load([
            'fundingSource',
            'receiver',
            'items.book',
            'items.shelf',
            'items.requestItem.request',
        ]);

        return view('modules.book-receipts.show', array_merge($this->shellData(), [
            'receipt' => $bookReceipt,
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['receipt_number'] = $this->nextNumber();

        BookReceipt::create($data);

        return redirect()
            ->route('book-receipts.index')
            ->with('success', 'Penerimaan buku berhasil disimpan.');
    }

    public function edit(BookReceipt $bookReceipt)
    {
        return view('modules.book-receipts.edit', array_merge($this->shellData(), $this->formData(), [
            'receipt' => $bookReceipt,
        ]));
    }

    public function update(Request $request, BookReceipt $bookReceipt)
    {
        $bookReceipt->update($this->validated($request));

        return redirect()
            ->route('book-receipts.index')
            ->with('success', 'Penerimaan buku berhasil diperbarui.');
    }

    public function destroy(BookReceipt $bookReceipt)
    {
        if ($bookReceipt->items()->exists()) {
            return redirect()
                ->route('book-receipts.index')
                ->with('error', 'Penerimaan tidak dapat dihapus karena masih memiliki item.');
        }

        $bookReceipt->delete();

        return redirect()
            ->route('book-receipts.index')
            ->with('success', 'Penerimaan buku berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'received_at' => ['required', 'date'],
            'source' => ['required', Rule::in(self::SOURCES)],
            'supplier' => ['nullable', 'string', 'max:255'],
            'invoice_no' => ['nullable', 'string', 'max:60'],
            'purchased_at' => ['nullable', 'date'],
            'funding_source_id' => ['nullable', 'uuid', 'exists:funding_sources,id'],
            'donor_name' => ['nullable', 'string', 'max:255'],
            'received_by' => ['required', 'uuid', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'received_at.required' => 'Tanggal terima wajib diisi.',
            'received_at.date' => 'Tanggal terima tidak valid.',
            'source.required' => 'Sumber perolehan wajib dipilih.',
            'purchased_at.date' => 'Tanggal pembelian tidak valid.',
            'funding_source_id.exists' => 'Sumber dana tidak ditemukan.',
            'received_by.required' => 'Penerima wajib dipilih.',
            'received_by.exists' => 'Penerima tidak ditemukan.',
        ]);

        foreach (['supplier', 'invoice_no', 'purchased_at', 'funding_source_id', 'donor_name', 'note'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function nextNumber(): string
    {
        $prefix = 'BR-'.now()->format('Ym').'-';
        $sequence = BookReceipt::where('receipt_number', 'like', $prefix.'%')->count();

        do {
            $sequence++;
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        } while (BookReceipt::where('receipt_number', $number)->exists());

        return $number;
    }
}
