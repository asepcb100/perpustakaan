@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $item->exists;
    $copyOptions = $bookCopies->map(fn ($copy) => [
        'value' => $copy->id,
        'label' => trim(implode(' — ', array_filter([$copy->inventory_number, $copy->book?->title, $copy->barcode]))),
        'condition' => $copy->condition?->value ?: '',
        'book_value' => $copy->purchase_price,
        'shelf' => $copy->shelf?->code ?: '-',
    ])->values();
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
<form method="POST" action="{{ $action }}" x-data="{
    copies: {{ \Illuminate\Support\Js::from($copyOptions) }},
    selectedCopy: {{ \Illuminate\Support\Js::from(old('book_copy_id', $item->book_copy_id)) }},
    condition: {{ \Illuminate\Support\Js::from(old('condition', $item->condition)) }},
    bookValue: {{ \Illuminate\Support\Js::from(old('book_value', $item->book_value)) }},
    get copy() { return this.copies.find((c) => c.value === this.selectedCopy) || null; },
    init() {
        const self = this;
        const init = (ref, placeholder) => { const $el = window.jQuery(ref); $el.select2({ width:'100%', placeholder, allowClear:true }); };
        init(this.$refs.writeOff, 'Pilih dokumen penghapusan...');
        init(this.$refs.copySelect, 'Pilih eksemplar...');
        init(this.$refs.condition, 'Pilih kondisi...');
        window.jQuery(this.$refs.copySelect).val(this.selectedCopy || null).trigger('change.select2');
        window.jQuery(this.$refs.condition).val(this.condition || null).trigger('change.select2');
        window.jQuery(this.$refs.copySelect).on('change', function() {
            self.selectedCopy = this.value;
            const c = self.copy;
            if (c && !self.condition && !self.bookValue) { self.condition = c.condition || ''; self.bookValue = c.book_value || ''; window.jQuery(self.$refs.condition).val(self.condition || null).trigger('change.select2'); }
        });
        window.jQuery(this.$refs.condition).on('change', function() { self.condition = this.value; });
    }
}" class="space-y-4">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Dokumen & Eksemplar</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Hubungkan eksemplar ke dokumen penghapusan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="write_off_id">Dokumen Penghapusan <span class="text-[#c0392b]">*</span></label>
                <select id="write_off_id" name="write_off_id" x-ref="writeOff" class="w-full" required>
                    <option value=""></option>
                    @foreach ($writeOffs as $writeOff)
                        <option value="{{ $writeOff->id }}" @selected(old('write_off_id', $item->write_off_id) === $writeOff->id)>{{ $writeOff->document_number }} — {{ $writeOff->proposed_at?->format('d/m/Y') }} ({{ $writeOff->status->label() }})</option>
                    @endforeach
                </select>
                @error('write_off_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="book_copy_id">Eksemplar <span class="text-[#c0392b]">*</span></label>
                <select id="book_copy_id" name="book_copy_id" x-ref="copySelect" class="w-full" required>
                    <option value=""></option>
                    @foreach ($copyOptions as $copy)
                        <option value="{{ $copy['value'] }}" @selected(old('book_copy_id', $item->book_copy_id) === $copy['value'])>{{ $copy['label'] }}</option>
                    @endforeach
                </select>
                @error('book_copy_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
        <div x-show="copy" x-cloak class="mt-3 rounded-lg bg-[#fafafa] px-3 py-2 text-[11px] text-[#606060]">
            <span class="font-medium text-[#0f0f0f]" x-text="copy ? copy.label : ''"></span> · <span x-text="'Rak ' + (copy ? copy.shelf : '-')"></span>
        </div>
    </div>
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Detail Penghapusan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kondisi, nilai, dan alasan penghapusan item.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="condition">Kondisi</label>
                <select id="condition" name="condition" x-ref="condition" class="w-full">
                    <option value=""></option>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition['value'] }}" @selected(old('condition', $item->condition) === $condition['value'])>{{ $condition['label'] }}</option>
                    @endforeach
                </select>
                @error('condition')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="book_value">Nilai Buku (Rp)</label>
                <input id="book_value" name="book_value" type="number" step="0.01" min="0" x-model="bookValue" class="{{ $inputClass }}" placeholder="0">
                @error('book_value')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="reason">Alasan</label>
                <input id="reason" name="reason" type="text" value="{{ old('reason', $item->reason) }}" class="{{ $inputClass }}" placeholder="Rusak berat / hilang">
                @error('reason')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <input id="note" name="note" type="text" value="{{ old('note', $item->note) }}" class="{{ $inputClass }}" placeholder="Catatan tambahan...">
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>
    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('book-write-off-items.show', $item) : route('book-write-off-items.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}</button>
    </div>
</form>
