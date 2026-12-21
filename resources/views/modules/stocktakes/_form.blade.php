@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'mb-1 block text-[12px] font-medium text-[#0f0f0f]';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $stocktake->exists;
    $selectedStatus = old('status', $stocktake->status?->value ?? 'draft');
@endphp

<form method="POST" action="{{ $action }}" x-data="{ status: @js($selectedStatus) }" class="space-y-4">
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Sesi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nomor sesi, nama kegiatan, dan cakupan rak yang diaudit.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="code">Nomor Sesi</label>
                <input id="code" name="code" type="text" value="{{ old('code', $stocktake->code) }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] font-mono text-[#606060]" readonly tabindex="-1">
                <p class="mt-1 text-[10px] text-[#909090]">Dibuat otomatis oleh sistem.</p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="title">Nama Sesi <span class="text-[#c0392b]">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $stocktake->title) }}" class="{{ $inputClass }}" placeholder="Contoh: Stok Opname Rak R-01" required autofocus>
                @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="shelf_id">Rak</label>
                <select id="shelf_id" name="shelf_id" class="{{ $inputClass }}">
                    <option value="">Semua rak</option>
                    @foreach ($shelves as $shelf)
                        <option value="{{ $shelf->id }}" @selected(old('shelf_id', $stocktake->shelf_id) === $shelf->id)>{{ $shelf->code }}@if ($shelf->name) &middot; {{ $shelf->name }}@endif</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[10px] text-[#909090]">Pilih rak agar eksemplar rak tersebut bisa dimuat sekaligus.</p>
                @error('shelf_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="status">Status <span class="text-[#c0392b]">*</span></label>
                <select id="status" name="status" x-model="status" class="{{ $inputClass }}" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="created_by">Petugas <span class="text-[#c0392b]">*</span></label>
                <select id="created_by" name="created_by" class="{{ $inputClass }}" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('created_by', $stocktake->created_by ?? auth()->id()) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('created_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="3" class="{{ $inputClass }}" placeholder="Instruksi audit, cakupan pemeriksaan, atau catatan lain...">{{ old('note', $stocktake->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-3 rounded-lg bg-[#fafafa] px-3 py-2 text-[11px] text-[#606060]">
            <p x-show="status === 'draft'">Draf: sesi belum dimulai. Item masih dapat ditambah, diubah, atau dihapus.</p>
            <p x-show="status === 'berlangsung'" x-cloak>Berlangsung: waktu mulai dicatat otomatis. Item masih dapat diperiksa dan diperbarui.</p>
            <p x-show="status === 'selesai'" x-cloak>Selesai: sesi dikunci dan waktu selesai dicatat. Item tidak dapat diubah lagi.</p>
            <p x-show="status === 'dibatalkan'" x-cloak>Dibatalkan: sesi ditutup tanpa menyelesaikan audit. Item tidak dapat diubah lagi.</p>
        </div>

        @if ($isEdit)
            <div class="mt-3 grid grid-cols-1 gap-3 border-t border-[#efefef] pt-3 text-[11px] text-[#606060] sm:grid-cols-2">
                <div>
                    <span class="font-medium text-[#0f0f0f]">Mulai:</span>
                    {{ $stocktake->started_at?->translatedFormat('d M Y H.i') ?: '-' }}
                </div>
                <div>
                    <span class="font-medium text-[#0f0f0f]">Selesai:</span>
                    {{ $stocktake->finished_at?->translatedFormat('d M Y H.i') ?: '-' }}
                </div>
            </div>
        @endif
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('stocktakes.show', $stocktake) : route('stocktakes.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Sesi' }}
        </button>
    </div>
</form>
