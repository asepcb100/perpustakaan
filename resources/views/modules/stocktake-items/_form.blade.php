@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $item->exists;
    $copyOptions = $bookCopies->map(fn ($copy) => [
        'value' => $copy->id,
        'label' => trim(implode(' — ', array_filter([$copy->inventory_number, $copy->book?->title, $copy->barcode]))),
        'shelf' => $copy->shelf?->code ?: '-',
        'location' => $copy->location?->value ?: '',
        'location_label' => $copy->location?->label() ?: '-',
        'condition' => $copy->condition?->value ?: '',
        'condition_label' => $copy->condition?->label() ?: '-',
    ])->values();
@endphp

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
    .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
    .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
    .select2-search--dropdown .select2-search__field { border: 1px solid #d8d8d8; border-radius: 0.375rem; font-size: 12px; padding: 6px 8px; }
    .select2-search--dropdown .select2-search__field:focus { border-color: #E8604F; outline: none; box-shadow: 0 0 0 1px #E8604F; }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #C9402F; }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<form method="POST" action="{{ $action }}" x-data="{
    copies: {{ \Illuminate\Support\Js::from($copyOptions) }},
    selectedCopy: {{ \Illuminate\Support\Js::from(old('book_copy_id', $item->book_copy_id)) }},
    foundLocation: {{ \Illuminate\Support\Js::from(old('found_location', $item->found_location)) }},
    foundCondition: {{ \Illuminate\Support\Js::from(old('found_condition', $item->found_condition)) }},
    get copy() { return this.copies.find((c) => c.value === this.selectedCopy) || null; },
    init() {
        const self = this;
        const initSelect = (ref, placeholder) => {
            const $el = window.jQuery(ref);
            $el.select2({ width: '100%', placeholder: placeholder, allowClear: true, language: { noResults: () => 'Tidak ditemukan', searching: () => 'Mencari...' } });
        };
        initSelect(this.$refs.stocktake, 'Pilih sesi stok opname...');
        initSelect(this.$refs.copySelect, 'Pilih eksemplar...');
        initSelect(this.$refs.foundLocation, 'Belum dicek');
        initSelect(this.$refs.foundCondition, 'Belum dicek');
        window.jQuery(this.$refs.copySelect).val(this.selectedCopy || null).trigger('change.select2');
        window.jQuery(this.$refs.foundLocation).val(this.foundLocation || null).trigger('change.select2');
        window.jQuery(this.$refs.foundCondition).val(this.foundCondition || null).trigger('change.select2');
        window.jQuery(this.$refs.copySelect).on('change', function() {
            self.selectedCopy = this.value;
            const c = self.copy;
            if (c && !self.foundLocation && !self.foundCondition) {
                self.foundLocation = c.location || '';
                self.foundCondition = c.condition || '';
                window.jQuery(self.$refs.foundLocation).val(self.foundLocation || null).trigger('change.select2');
                window.jQuery(self.$refs.foundCondition).val(self.foundCondition || null).trigger('change.select2');
            }
        });
        window.jQuery(this.$refs.foundLocation).on('change', function() { self.foundLocation = this.value; });
        window.jQuery(this.$refs.foundCondition).on('change', function() { self.foundCondition = this.value; });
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Sesi & Eksemplar</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pilih sesi stok opname dan eksemplar yang diperiksa.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="stocktake_id">Sesi Stok Opname <span class="text-[#c0392b]">*</span></label>
                <select id="stocktake_id" name="stocktake_id" x-ref="stocktake" class="w-full" required>
                    <option value=""></option>
                    @foreach ($stocktakes as $stocktake)
                        <option value="{{ $stocktake->id }}" @selected(old('stocktake_id', $item->stocktake_id) === $stocktake->id)>
                            {{ $stocktake->code }} — {{ $stocktake->title }}{{ $stocktake->shelf ? ' ('.$stocktake->shelf->code.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('stocktake_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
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
            <span class="font-medium text-[#0f0f0f]" x-text="copy ? copy.label : ''"></span>
            <span> · </span>
            <span x-text="'Rak ' + (copy ? copy.shelf : '-')"></span>
            <span> · </span>
            <span x-text="'Ekspektasi: ' + (copy ? copy.location_label : '-') + ', kondisi ' + (copy ? copy.condition_label : '-')"></span>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Hasil Pemeriksaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Catat lokasi/kondisi yang ditemukan saat pemeriksaan fisik.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="found_location">Lokasi Ditemukan</label>
                <select id="found_location" name="found_location" x-ref="foundLocation" class="w-full">
                    <option value=""></option>
                    @foreach ($locations as $location)
                        <option value="{{ $location['value'] }}" @selected(old('found_location', $item->found_location) === $location['value'])>{{ $location['label'] }}</option>
                    @endforeach
                </select>
                @error('found_location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="found_condition">Kondisi Ditemukan</label>
                <select id="found_condition" name="found_condition" x-ref="foundCondition" class="w-full">
                    <option value=""></option>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition['value'] }}" @selected(old('found_condition', $item->found_condition) === $condition['value'])>{{ $condition['label'] }}</option>
                    @endforeach
                </select>
                @error('found_condition')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="3" class="{{ $inputClass }}" placeholder="Catatan hasil pemeriksaan...">{{ old('note', $item->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('stocktake-items.show', $item) : route('stocktake-items.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
        </button>
    </div>
</form>
