@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $copy->exists;
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Buku &amp; Inventaris</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pilih judul dan identitas unit fisik.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="book_id">Buku <span class="text-[#c0392b]">*</span></label>
                <select id="book_id" name="book_id" class="{{ $inputClass }}" required>
                    <option value="">Pilih buku...</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id', $copy->book_id) === $book->id)>{{ $book->title }}{{ $book->author ? ' — '.$book->author : '' }}</option>
                    @endforeach
                </select>
                @error('book_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="inventory_number">Nomor Inventaris</label>
                <input id="inventory_number" name="inventory_number" type="text" value="{{ old('inventory_number', $copy->inventory_number) }}" class="{{ $inputClass }}" placeholder="{{ $isEdit ? '' : 'Kosongkan untuk otomatis' }}">
                <p class="mt-1 text-[10px] text-[#909090]">Terisi otomatis jika dikosongkan.</p>
                @error('inventory_number')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="barcode">Barcode</label>
                <input id="barcode" name="barcode" type="text" value="{{ old('barcode', $copy->barcode) }}" class="{{ $inputClass }}" placeholder="{{ $isEdit ? '' : 'Kosongkan untuk otomatis' }}">
                <p class="mt-1 text-[10px] text-[#909090]">Terisi otomatis jika dikosongkan.</p>
                @error('barcode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            @if ($isEdit)
                <div class="sm:col-span-2">
                    <div class="rounded-lg border border-[#efefef] bg-[#fafafa] px-3 py-2">
                        <div class="text-[11px] font-medium text-[#606060]">Token QR</div>
                        <div class="mt-0.5 break-all font-mono text-[11px] text-[#0f0f0f]">{{ $copy->qr_token }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Penempatan &amp; Kondisi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Lokasi rak dan status fisik eksemplar.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="shelf_id">Rak</label>
                <select id="shelf_id" name="shelf_id" class="{{ $inputClass }}">
                    <option value="">Tanpa rak</option>
                    @foreach ($shelves as $shelf)
                        <option value="{{ $shelf->id }}" @selected(old('shelf_id', $copy->shelf_id) === $shelf->id)>{{ $shelf->code }} — {{ $shelf->name }}</option>
                    @endforeach
                </select>
                @error('shelf_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="condition">Kondisi <span class="text-[#c0392b]">*</span></label>
                <select id="condition" name="condition" class="{{ $inputClass }}" required>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition->value }}" @selected(old('condition', $copy->condition?->value) === $condition->value)>{{ $condition->label() }}</option>
                    @endforeach
                </select>
                @error('condition')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="location">Lokasi <span class="text-[#c0392b]">*</span></label>
                <select id="location" name="location" class="{{ $inputClass }}" required>
                    @foreach ($locations as $location)
                        <option value="{{ $location->value }}" @selected(old('location', $copy->location?->value) === $location->value)>{{ $location->label() }}</option>
                    @endforeach
                </select>
                @error('location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="label_printed_at">Label Dicetak</label>
                <input id="label_printed_at" name="label_printed_at" type="date" value="{{ old('label_printed_at', $copy->label_printed_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('label_printed_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Data Perolehan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Asal, biaya, dan sumber dana eksemplar.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="acquisition_type">Jenis Perolehan <span class="text-[#c0392b]">*</span></label>
                <select id="acquisition_type" name="acquisition_type" class="{{ $inputClass }}" required>
                    @foreach ($acquisitionTypes as $type)
                        <option value="{{ $type }}" @selected(old('acquisition_type', $copy->acquisition_type) === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
                @error('acquisition_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="received_at">Tanggal Diterima</label>
                <input id="received_at" name="received_at" type="date" value="{{ old('received_at', $copy->received_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('received_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="purchase_year">Tahun Pembelian</label>
                <input id="purchase_year" name="purchase_year" type="number" min="1900" max="2100" value="{{ old('purchase_year', $copy->purchase_year) }}" class="{{ $inputClass }}" placeholder="{{ date('Y') }}">
                @error('purchase_year')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="purchase_price">Harga Pembelian</label>
                <input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" value="{{ old('purchase_price', $copy->purchase_price) }}" class="{{ $inputClass }}" placeholder="0">
                @error('purchase_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="funding_source_id">Sumber Dana</label>
                <select id="funding_source_id" name="funding_source_id" class="{{ $inputClass }}">
                    <option value="">Tanpa sumber dana</option>
                    @foreach ($fundingSources as $fundingSource)
                        <option value="{{ $fundingSource->id }}" @selected(old('funding_source_id', $copy->funding_source_id) === $fundingSource->id)>{{ $fundingSource->name }}</option>
                    @endforeach
                </select>
                @error('funding_source_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="donor_name">Nama Donatur</label>
                <input id="donor_name" name="donor_name" type="text" value="{{ old('donor_name', $copy->donor_name) }}" class="{{ $inputClass }}" placeholder="Jika berasal dari hibah">
                @error('donor_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Catatan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kondisi khusus atau keterangan tambahan (opsional).</p>
        <textarea id="notes" name="notes" rows="3" class="{{ $inputClass }}" placeholder="Catatan eksemplar...">{{ old('notes', $copy->notes) }}</textarea>
        @error('notes')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('book-copies.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Eksemplar' }}
        </button>
    </div>
</form>
