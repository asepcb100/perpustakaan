@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $movement->exists;
    $copyOptions = $bookCopies->map(fn ($copy) => ['value'=>$copy->id,'label'=>trim(implode(' — ', array_filter([$copy->inventory_number,$copy->book?->title,$copy->barcode])) )])->values();
@endphp
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
    .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
    .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<form method="POST" action="{{ $action }}" x-data="{ init(){ ['bookCopy','movementType','userId','loanItem','receiptId','writeOffId'].forEach((k)=>{ const ref=this.$refs[k]; if(!ref) return; const $el=window.jQuery(ref); $el.select2({width:'100%', placeholder: ref.dataset.placeholder || 'Pilih...', allowClear: !ref.required}); }); } }" class="space-y-4">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Pergerakan Utama</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Catat perpindahan/status eksemplar buku.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="book_copy_id">Eksemplar <span class="text-[#c0392b]">*</span></label>
                <select id="book_copy_id" name="book_copy_id" x-ref="bookCopy" data-placeholder="Pilih eksemplar..." class="w-full" required>
                    <option value=""></option>
                    @foreach ($copyOptions as $copy)
                        <option value="{{ $copy['value'] }}" @selected(old('book_copy_id', $movement->book_copy_id) === $copy['value'])>{{ $copy['label'] }}</option>
                    @endforeach
                </select>
                @error('book_copy_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="movement_type">Jenis Pergerakan <span class="text-[#c0392b]">*</span></label>
                <select id="movement_type" name="movement_type" x-ref="movementType" data-placeholder="Pilih jenis..." class="w-full" required>
                    <option value=""></option>
                    @foreach ($movementTypes as $type)
                        <option value="{{ $type['value'] }}" @selected(old('movement_type', $movement->movement_type?->value ?? $movement->movement_type) === $type['value'])>{{ $type['label'] }}</option>
                    @endforeach
                </select>
                @error('movement_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="occurred_at">Waktu Kejadian <span class="text-[#c0392b]">*</span></label>
                <input id="occurred_at" name="occurred_at" type="datetime-local" value="{{ old('occurred_at', optional($movement->occurred_at)->format('Y-m-d\TH:i')) }}" class="{{ $inputClass }}" required>
                @error('occurred_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="user_id">Petugas</label>
                <select id="user_id" name="user_id" x-ref="userId" data-placeholder="Pilih petugas..." class="w-full">
                    <option value=""></option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $movement->user_id) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="from_location">Lokasi Asal</label>
                <input id="from_location" name="from_location" type="text" value="{{ old('from_location', $movement->from_location) }}" class="{{ $inputClass }}" placeholder="contoh: rak">
            </div>
            <div>
                <label class="{{ $labelClass }}" for="to_location">Lokasi Tujuan</label>
                <input id="to_location" name="to_location" type="text" value="{{ old('to_location', $movement->to_location) }}" class="{{ $inputClass }}" placeholder="contoh: dipinjam">
            </div>
            <div>
                <label class="{{ $labelClass }}" for="from_condition">Kondisi Asal</label>
                <input id="from_condition" name="from_condition" type="text" value="{{ old('from_condition', $movement->from_condition) }}" class="{{ $inputClass }}" placeholder="contoh: baik">
            </div>
            <div>
                <label class="{{ $labelClass }}" for="to_condition">Kondisi Tujuan</label>
                <input id="to_condition" name="to_condition" type="text" value="{{ old('to_condition', $movement->to_condition) }}" class="{{ $inputClass }}" placeholder="contoh: rusak">
            </div>
        </div>
    </div>
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Referensi (Opsional)</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Hubungkan pergerakan ke transaksi terkait bila ada.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="loan_item_id">Item Peminjaman</label>
                <select id="loan_item_id" name="loan_item_id" x-ref="loanItem" data-placeholder="Tanpa referensi" class="w-full">
                    <option value=""></option>
                    @foreach ($loanItems as $loanItem)
                        <option value="{{ $loanItem->id }}" @selected(old('loan_item_id', $movement->loan_item_id) === $loanItem->id)>{{ $loanItem->loan?->loan_number ?: 'Loan' }} — {{ $loanItem->bookCopy?->book?->title ?: 'Eksemplar' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="receipt_id">Penerimaan</label>
                <select id="receipt_id" name="receipt_id" x-ref="receiptId" data-placeholder="Tanpa referensi" class="w-full">
                    <option value=""></option>
                    @foreach ($receipts as $receipt)
                        <option value="{{ $receipt->id }}" @selected(old('receipt_id', $movement->receipt_id) === $receipt->id)>{{ $receipt->receipt_number }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="write_off_id">Penghapusan</label>
                <select id="write_off_id" name="write_off_id" x-ref="writeOffId" data-placeholder="Tanpa referensi" class="w-full">
                    <option value=""></option>
                    @foreach ($writeOffs as $writeOff)
                        <option value="{{ $writeOff->id }}" @selected(old('write_off_id', $movement->write_off_id) === $writeOff->id)>{{ $writeOff->document_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="3" class="{{ $inputClass }}" placeholder="Catatan pergerakan...">{{ old('notes', $movement->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('book-movements.show', $movement) : route('book-movements.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pergerakan' }}</button>
    </div>
</form>
