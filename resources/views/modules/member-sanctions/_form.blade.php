@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $sanction->exists;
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Data Sanksi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Anggota, jenis sanksi, dan alasan pemberian.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="member_id">Anggota <span class="text-[#c0392b]">*</span></label>
                <select id="member_id" name="member_id" class="{{ $inputClass }}" required>
                    <option value="">Pilih anggota…</option>
                    @foreach ($members as $memberOption)
                        <option value="{{ $memberOption->id }}" @selected(old('member_id', $sanction->member_id) === $memberOption->id)>{{ $memberOption->name }} — {{ $memberOption->member_no }}</option>
                    @endforeach
                </select>
                @error('member_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="type">Jenis Sanksi <span class="text-[#c0392b]">*</span></label>
                <select id="type" name="type" class="{{ $inputClass }}" required>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $sanction->type?->value) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
                @error('type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="reason">Alasan</label>
                <input id="reason" name="reason" type="text" value="{{ old('reason', $sanction->reason) }}" class="{{ $inputClass }}" placeholder="Contoh: terlambat mengembalikan 3 kali">
                @error('reason')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Periode Sanksi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Rentang waktu berlakunya sanksi.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="starts_at">Tanggal Mulai <span class="text-[#c0392b]">*</span></label>
                <input id="starts_at" name="starts_at" type="date" value="{{ old('starts_at', $sanction->starts_at?->format('Y-m-d')) }}" class="{{ $inputClass }}" required>
                @error('starts_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="ends_at">Tanggal Berakhir</label>
                <input id="ends_at" name="ends_at" type="date" value="{{ old('ends_at', $sanction->ends_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                <p class="mt-1 text-[10px] text-[#909090]">Kosongkan jika sanksi tidak dibatasi waktu.</p>
                @error('ends_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    @if ($isEdit)
        <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
            <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Pencabutan</h3>
            <p class="mb-3 text-[11px] text-[#606060]">Isi tanggal cabut untuk mengakhiri sanksi lebih awal.</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="{{ $labelClass }}" for="revoked_at">Tanggal Dicabut</label>
                    <input id="revoked_at" name="revoked_at" type="date" value="{{ old('revoked_at', $sanction->revoked_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                    @error('revoked_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="revoke_reason">Alasan Pencabutan</label>
                    <input id="revoke_reason" name="revoke_reason" type="text" value="{{ old('revoke_reason', $sanction->revoke_reason) }}" class="{{ $inputClass }}" placeholder="Wajib jika tanggal dicabut diisi">
                    @error('revoke_reason')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('member-sanctions.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Sanksi' }}
        </button>
    </div>
</form>
