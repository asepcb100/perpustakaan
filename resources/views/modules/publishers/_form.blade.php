@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $publisher->exists;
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Penerbit</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nama penerbit wajib, kontak membantu penelusuran pengadaan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="name">Nama Penerbit <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $publisher->name) }}" class="{{ $inputClass }}" placeholder="Contoh: Pusat Kurikulum" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="city">Kota</label>
                <input id="city" name="city" type="text" value="{{ old('city', $publisher->city) }}" class="{{ $inputClass }}" placeholder="Contoh: Jakarta">
                @error('city')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="phone">Telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $publisher->phone) }}" class="{{ $inputClass }}" placeholder="Contoh: 021-5551234">
                @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $publisher->email) }}" class="{{ $inputClass }}" placeholder="Contoh: kontak@penerbit.co.id">
                @error('email')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="website">Website</label>
                <input id="website" name="website" type="text" value="{{ old('website', $publisher->website) }}" class="{{ $inputClass }}" placeholder="Contoh: https://penerbit.co.id">
                @error('website')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Alamat &amp; Catatan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Informasi tambahan untuk keperluan administrasi (opsional).</p>
        <div class="space-y-3">
            <div>
                <label class="{{ $labelClass }}" for="address">Alamat</label>
                <input id="address" name="address" type="text" value="{{ old('address', $publisher->address) }}" class="{{ $inputClass }}" placeholder="Alamat kantor penerbit">
                @error('address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="4" class="{{ $inputClass }}" placeholder="Catatan internal...">{{ old('note', $publisher->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('publishers.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Penerbit' }}
        </button>
    </div>
</form>
