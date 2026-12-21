@php
    $setting = $librarySetting ?? new \App\Models\LibrarySetting();
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[11px] font-medium text-[#606060] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $submitLabel = $submitLabel ?? 'Simpan';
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Pengaturan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kunci unik dan tipe nilai pengaturan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="key">Kunci <span class="text-[#c0392b]">*</span></label>
                <input id="key" name="key" type="text" value="{{ old('key', $setting->key) }}" class="{{ $inputClass }}" placeholder="Contoh: max_loan_days" required>
                @error('key')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="type">Tipe</label>
                <select id="type" name="type" class="{{ $inputClass }}">
                    <option value="">-- Pilih --</option>
                    <option value="string" {{ old('type', $setting->type) === 'string' ? 'selected' : '' }}>String</option>
                    <option value="integer" {{ old('type', $setting->type) === 'integer' ? 'selected' : '' }}>Integer</option>
                    <option value="decimal" {{ old('type', $setting->type) === 'decimal' ? 'selected' : '' }}>Decimal</option>
                    <option value="date" {{ old('type', $setting->type) === 'date' ? 'selected' : '' }}>Tanggal</option>
                </select>
                @error('type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Nilai &amp; Deskripsi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Isi nilai pengaturan dan penjelasan singkatnya.</p>
        <div class="grid grid-cols-1 gap-3">
            <div>
                <label class="{{ $labelClass }}" for="value">Nilai</label>
                <input id="value" name="value" type="text" value="{{ old('value', $setting->value) }}" class="{{ $inputClass }}" placeholder="Contoh: 7">
                @error('value')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="{{ $inputClass }}" placeholder="Contoh: Batas maksimal hari peminjaman">{{ old('description', $setting->description) }}</textarea>
                @error('description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('library-settings.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $submitLabel }}
        </button>
    </div>
</form>
