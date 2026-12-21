@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $item->exists;
    $bookOptions = $books->map(fn ($book) => [
        'value' => $book->id,
        'label' => $book->title.($book->author ? ' — '.$book->author : ''),
        'title' => $book->title,
        'isbn' => $book->isbn,
        'publisher' => $book->publisher?->name,
    ])->values()->all();
@endphp

<form method="POST" action="{{ $action }}" x-data="{
    title: @js(old('title', $item->title)),
    isbn: @js(old('isbn', $item->isbn)),
    publisher: @js(old('publisher', $item->publisher)),
    qty: @js(old('qty_requested', $item->qty_requested ?? 1)),
    price: @js(old('est_price', $item->est_price)),
    books: JSON.parse(document.getElementById('procurement-item-books').textContent),
    pick(id) {
        const book = this.books.find((row) => row.value === id);
        if (!book) return;
        this.title = book.title || this.title;
        this.isbn = book.isbn || this.isbn;
        this.publisher = book.publisher || this.publisher;
    },
    get subtotal() {
        const qty = parseFloat(this.qty) || 0;
        const price = parseFloat(this.price) || 0;
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(qty * price);
    }
}" class="space-y-4">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <script id="procurement-item-books" type="application/json">@json($bookOptions)</script>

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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Permintaan Induk</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Item ini akan menjadi rincian dari permintaan pengadaan yang dipilih.</p>
        <div>
            <label class="{{ $labelClass }}" for="request_id">Permintaan Pengadaan <span class="text-[#c0392b]">*</span></label>
            <select id="request_id" name="request_id" class="{{ $inputClass }}" required>
                <option value="">Pilih permintaan...</option>
                @foreach ($requests as $request)
                    <option value="{{ $request->id }}" @selected(old('request_id', $item->request_id) === $request->id)>{{ $request->number }} — {{ $request->title }}</option>
                @endforeach
            </select>
            @error('request_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Detail Item</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Data judul yang diminta. Pilih buku katalog untuk mengisi otomatis.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="book_id">Buku Katalog</label>
                <select id="book_id" name="book_id" class="{{ $inputClass }}" @change="pick($event.target.value)">
                    <option value="">Tanpa buku katalog</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id', $item->book_id) === $book->id)>{{ $book->title }}{{ $book->author ? ' — '.$book->author : '' }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[10px] text-[#909090]">Opsional. Pilih jika item sudah ada di katalog.</p>
                @error('book_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="title">Judul Item <span class="text-[#c0392b]">*</span></label>
                <input id="title" name="title" type="text" x-model="title" class="{{ $inputClass }}" placeholder="Judul buku yang diminta" required autofocus>
                @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="isbn">ISBN</label>
                <input id="isbn" name="isbn" type="text" x-model="isbn" class="{{ $inputClass }}" placeholder="978-...">
                @error('isbn')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="publisher">Penerbit</label>
                <input id="publisher" name="publisher" type="text" x-model="publisher" class="{{ $inputClass }}" placeholder="Nama penerbit">
                @error('publisher')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="qty_requested">Jumlah Diminta <span class="text-[#c0392b]">*</span></label>
                <input id="qty_requested" name="qty_requested" type="number" min="1" x-model="qty" class="{{ $inputClass }}" placeholder="1" required>
                @error('qty_requested')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="est_price">Estimasi Harga Satuan</label>
                <input id="est_price" name="est_price" type="number" step="0.01" min="0" x-model="price" class="{{ $inputClass }}" placeholder="0">
                @error('est_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between rounded-lg border border-[#efefef] bg-[#fafafa] px-3 py-2">
                    <span class="text-[11px] font-medium text-[#606060]">Estimasi subtotal</span>
                    <span class="text-[12px] font-semibold text-[#0f0f0f]" x-text="subtotal"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('procurement-request-items.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
        </button>
    </div>
</form>
