@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $schoolStructure->exists;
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Data Pengelola</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Informasi personel pengelola perpustakaan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="name">Nama Lengkap <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $schoolStructure->name) }}" class="{{ $inputClass }}" placeholder="Nama sesuai identitas" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="nip">NIP</label>
                <input id="nip" name="nip" type="text" value="{{ old('nip', $schoolStructure->nip) }}" class="{{ $inputClass }}" placeholder="NIP (opsional)">
                @error('nip')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="phone">No. HP</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $schoolStructure->phone) }}" class="{{ $inputClass }}" placeholder="08xxxxxxxxxx">
                @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Peran & Jabatan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Tentukan peran struktur dan urutan tampil.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="role">Peran <span class="text-[#c0392b]">*</span></label>
                <select id="role" name="role" class="{{ $inputClass }}" required>
                    <option value="">Pilih peran…</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $schoolStructure->role?->value) === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                @error('role')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="position_label">Label Jabatan</label>
                <input id="position_label" name="position_label" type="text" value="{{ old('position_label', $schoolStructure->position_label) }}" class="{{ $inputClass }}" placeholder="Contoh: Kepala Perpustakaan">
                @error('position_label')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="sort_order">Urutan Tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $schoolStructure->sort_order ?? 0) }}" class="{{ $inputClass }}" placeholder="0">
                @error('sort_order')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-end pb-1">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_active', $schoolStructure->is_active ?? true))>
                    <span class="text-[12px] text-[#0f0f0f]">Aktif ditampilkan</span>
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('school-structures.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
        </button>
    </div>
</form>
