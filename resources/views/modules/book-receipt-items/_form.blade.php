@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $item->exists;
    $bookOptions = $books->map(fn ($book) => [
        'value' => $book->id,
        'label' => $book->title.($book->author ? ' - '.$book->author : ''),
        'isbn' => $book->isbn,
    ])->values();
@endphp

<form method="POST" action="{{ $action }}" x-data="{
    books: {{ \Illuminate\Support\Js::from($bookOptions) }},
    bookId: {{ \Illuminate\Support\Js::from(old('book_id', $item->book_id)) }},
    qtyGood: {{ \Illuminate\Support\Js::from(old('qty_good', $item->qty_good ?? 1)) }},
    qtyDamaged: {{ \Illuminate\Support\Js::from(old('qty_damaged', $item->qty_damaged ?? 0)) }},
    unitPrice: {{ \Illuminate\Support\Js::from(old('unit_price', $item->unit_price)) }},
    get selectedBook() { return this.books.find((book) => book.value === this.bookId) || null; },
    get totalQty() { return (parseInt(this.qtyGood || 0, 10) || 0) + (parseInt(this.qtyDamaged || 0, 10) || 0); },
    get totalValue() {
        const price = parseFloat(this.unitPrice);
        if (Number.isNaN(price)) return '-';
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price * this.totalQty);
    }
}" class="space-y-4">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Dokumen Penerimaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Item ini akan menjadi rincian dari penerimaan buku yang dipilih.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="receipt_id">Penerimaan <span class="text-[#c0392b]">*</span></label>
                <select id="receipt_id" name="receipt_id" class="{{ $inputClass }}" required>
                    <option value="">Pilih penerimaan...</option>
                    @foreach ($receipts as $receipt)
                        <option value="{{ $receipt->id }}" @selected(old('receipt_id', $item->receipt_id) === $receipt->id)>
                            {{ $receipt->receipt_number }} - {{ $receipt->received_at?->format('d/m/Y') }} ({{ ucfirst($receipt->source) }})
                        </option>
                    @endforeach
                </select>
                @error('receipt_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="request_item_id">Referensi Item Pengadaan</label>
                <select id="request_item_id" name="request_item_id" class="{{ $inputClass }}">
                    <option value="">Tanpa referensi</option>
                    @foreach ($requestItems as $requestItem)
                        <option value="{{ $requestItem->id }}" @selected(old('request_item_id', $item->request_item_id) === $requestItem->id)>
                            {{ $requestItem->request?->number ?: 'PR' }} - {{ $requestItem->title }} ({{ $requestItem->qty_requested }} diminta)
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-[10px] text-[#909090]">Opsional. Hubungkan item ini dengan permintaan pengadaan.</p>
                @error('request_item_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Detail Buku</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pilih buku katalog yang diterima.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="book_id">Buku <span class="text-[#c0392b]">*</span></label>
                <select id="book_id" name="book_id" x-model="bookId" class="{{ $inputClass }}" required>
                    <option value="">Pilih buku...</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id', $item->book_id) === $book->id)>
                            {{ $book->title }}{{ $book->author ? ' - '.$book->author : '' }}{{ $book->isbn ? ' ('.$book->isbn.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('book_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                <p class="mt-1 text-[10px] text-[#909090]" x-show="selectedBook && selectedBook.isbn">ISBN: <span class="font-mono" x-text="selectedBook ? selectedBook.isbn : ''"></span></p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="shelf_id">Rak Penyimpanan</label>
                <select id="shelf_id" name="shelf_id" class="{{ $inputClass }}">
                    <option value="">Tanpa rak</option>
                    @foreach ($shelves as $shelf)
                        <option value="{{ $shelf->id }}" @selected(old('shelf_id', $item->shelf_id) === $shelf->id)>
                            {{ $shelf->code }}{{ $shelf->name ? ' - '.$shelf->name : '' }}
                        </option>
                    @endforeach
                </select>
                @error('shelf_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="unit_price">Harga Satuan</label>
                <input id="unit_price" name="unit_price" type="number" step="0.01" min="0" x-model="unitPrice" class="{{ $inputClass }}" placeholder="0">
                @error('unit_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Jumlah & Kondisi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Catat jumlah eksemplar yang diterima dalam kondisi baik/rusak.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="qty_good">Jumlah Baik <span class="text-[#c0392b]">*</span></label>
                <input id="qty_good" name="qty_good" type="number" min="0" x-model="qtyGood" class="{{ $inputClass }}" required>
                @error('qty_good')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="qty_damaged">Jumlah Rusak <span class="text-[#c0392b]">*</span></label>
                <input id="qty_damaged" name="qty_damaged" type="number" min="0" x-model="qtyDamaged" class="{{ $inputClass }}" required>
                @error('qty_damaged')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between rounded-lg border border-[#efefef] bg-[#fafafa] px-3 py-2 text-[12px]">
                    <span class="text-[#606060]">Total diterima: <span class="font-semibold text-[#0f0f0f]" x-text="totalQty"></span> eksemplar</span>
                    <span class="text-[#606060]">Nilai: <span class="font-semibold text-[#0f0f0f]" x-text="totalValue"></span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('book-receipt-items.show', $item) : route('book-receipt-items.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
        </button>
    </div>
</form>
