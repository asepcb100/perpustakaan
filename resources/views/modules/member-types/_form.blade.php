@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $memberType->exists;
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Jenis</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nama tampilan dan kode unik jenis anggota.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="name">Nama Jenis <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $memberType->name) }}" class="{{ $inputClass }}" placeholder="Contoh: Siswa" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="code">Kode <span class="text-[#c0392b]">*</span></label>
                <input id="code" name="code" type="text" value="{{ old('code', $memberType->code) }}" class="{{ $inputClass }} uppercase" placeholder="Contoh: SISWA" required>
                @error('code')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Aturan Peminjaman</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Batas pinjam, durasi, perpanjangan, dan denda.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="max_borrow">Maksimal Pinjam <span class="text-[#c0392b]">*</span></label>
                <input id="max_borrow" name="max_borrow" type="number" min="0" max="999" value="{{ old('max_borrow', $memberType->max_borrow ?? 3) }}" class="{{ $inputClass }}" required>
                @error('max_borrow')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="borrow_days">Lama Pinjam (hari) <span class="text-[#c0392b]">*</span></label>
                <input id="borrow_days" name="borrow_days" type="number" min="1" max="365" value="{{ old('borrow_days', $memberType->borrow_days ?? 7) }}" class="{{ $inputClass }}" required>
                @error('borrow_days')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="max_renewals">Maksimal Perpanjangan <span class="text-[#c0392b]">*</span></label>
                <input id="max_renewals" name="max_renewals" type="number" min="0" max="99" value="{{ old('max_renewals', $memberType->max_renewals ?? 1) }}" class="{{ $inputClass }}" required>
                @error('max_renewals')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="fine_per_day">Denda per Hari (Rp) <span class="text-[#c0392b]">*</span></label>
                <input id="fine_per_day" name="fine_per_day" type="number" min="0" max="1000000" step="500" value="{{ old('fine_per_day', $memberType->fine_per_day ?? 1000) }}" class="{{ $inputClass }}" required>
                @error('fine_per_day')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_active', $memberType->is_active ?? true))>
            <span class="text-[12px] text-[#0f0f0f]">Jenis anggota aktif (dapat dipilih saat mendaftarkan anggota)</span>
        </label>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('member-types.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis' }}
        </button>
    </div>
</form>
