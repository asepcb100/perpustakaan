@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $shelf->exists;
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Rak</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kode unik dan nama rak.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="code">Kode <span class="text-[#c0392b]">*</span></label>
                <input id="code" name="code" type="text" value="{{ old('code', $shelf->code) }}" class="{{ $inputClass }} uppercase" placeholder="Contoh: R-01" required>
                @error('code')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="name">Nama Rak <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $shelf->name) }}" class="{{ $inputClass }}" placeholder="Contoh: Rak Fiksi" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="location">Lokasi</label>
                <input id="location" name="location" type="text" value="{{ old('location', $shelf->location) }}" class="{{ $inputClass }}" placeholder="Contoh: Ruang Baca">
                @error('location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('shelves.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Rak' }}
        </button>
    </div>
</form>
