@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $schoolProfile->exists;

    $existingLogo = old('logo_path', $schoolProfile->logo_path);
    $logoPreviewUrl = $existingLogo
        ? (\Illuminate\Support\Str::startsWith($existingLogo, ['http://', 'https://', '/'])
            ? $existingLogo
            : (\Illuminate\Support\Str::startsWith($existingLogo, 'storage/') || \Illuminate\Support\Str::startsWith($existingLogo, 'assets/') || \Illuminate\Support\Str::startsWith($existingLogo, 'images/')
                ? asset($existingLogo)
                : asset('storage/'.ltrim($existingLogo, '/'))))
        : null;
    $logoInitial = strtoupper(mb_substr($schoolProfile->name ?: 'S', 0, 1));
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4" enctype="multipart/form-data">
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

    {{-- Logo --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Logo Sekolah</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Unggah logo untuk ditampilkan pada halaman login dan profil.</p>
        <div class="flex items-center gap-4">
            <div id="logo-preview" class="h-20 w-20 shrink-0 overflow-hidden rounded-full border border-[#d8d8d8] bg-white flex items-center justify-center">
                @if ($logoPreviewUrl)
                    <img id="logo-preview-img" src="{{ $logoPreviewUrl }}" alt="Logo" class="h-full w-full object-contain p-1.5">
                    <span id="logo-preview-fallback" class="hidden text-[22px] font-extrabold text-[#C9402F]">{{ $logoInitial }}</span>
                @else
                    <img id="logo-preview-img" src="" alt="Logo" class="hidden h-full w-full object-contain p-1.5">
                    <span id="logo-preview-fallback" class="text-[22px] font-extrabold text-[#C9402F]">{{ $logoInitial }}</span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-[12px] text-[#444] file:mr-3 file:rounded-lg file:border-0 file:bg-[#f2f2f2] file:px-3 file:py-2 file:text-[12px] file:font-medium file:text-[#0f0f0f] hover:file:bg-[#e8e8e8]">
                <p class="mt-1 text-[11px] text-[#808080]">PNG/JPG/WEBP, maks. 2MB. Pilih file untuk preview langsung.</p>
                @if ($schoolProfile->logo_path)
                    <label class="mt-2 inline-flex items-center gap-2 text-[12px] text-[#444]">
                        <input type="checkbox" name="remove_logo" value="1" id="remove_logo" class="rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]">
                        <span>Hapus logo</span>
                    </label>
                @endif
                @error('logo')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    @php
        $existingLibraryPhoto = old('library_photo_path', $schoolProfile->library_photo_path);
        $libraryPhotoPreviewUrl = $existingLibraryPhoto
            ? (\Illuminate\Support\Str::startsWith($existingLibraryPhoto, ['http://', 'https://', '/'])
                ? $existingLibraryPhoto
                : (\Illuminate\Support\Str::startsWith($existingLibraryPhoto, 'storage/') || \Illuminate\Support\Str::startsWith($existingLibraryPhoto, 'assets/') || \Illuminate\Support\Str::startsWith($existingLibraryPhoto, 'images/')
                    ? asset($existingLibraryPhoto)
                    : asset('storage/'.ltrim($existingLibraryPhoto, '/'))))
            : null;
    @endphp
    {{-- Foto Perpustakaan --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Foto Perpustakaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Foto ruang/perpustakaan untuk ditampilkan di profil publik.</p>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
            <div id="library-photo-preview" class="h-40 w-full sm:w-64 shrink-0 overflow-hidden rounded-xl border border-[#d8d8d8] bg-[#f2f2f2] flex items-center justify-center">
                @if ($libraryPhotoPreviewUrl)
                    <img id="library-photo-preview-img" src="{{ $libraryPhotoPreviewUrl }}" alt="Foto Perpustakaan" class="h-full w-full object-cover">
                    <span id="library-photo-preview-fallback" class="hidden text-[12px] text-[#808080]">Tidak ada foto</span>
                @else
                    <img id="library-photo-preview-img" src="" alt="Foto Perpustakaan" class="hidden h-full w-full object-cover">
                    <span id="library-photo-preview-fallback" class="text-[12px] text-[#808080]">Tidak ada foto</span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <input id="library_photo" name="library_photo" type="file" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-[12px] text-[#444] file:mr-3 file:rounded-lg file:border-0 file:bg-[#f2f2f2] file:px-3 file:py-2 file:text-[12px] file:font-medium file:text-[#0f0f0f] hover:file:bg-[#e8e8e8]">
                <p class="mt-1 text-[11px] text-[#808080]">PNG/JPG/WEBP, maks. 4MB.</p>
                @if ($schoolProfile->library_photo_path)
                    <label class="mt-2 inline-flex items-center gap-2 text-[12px] text-[#444]">
                        <input type="checkbox" name="remove_library_photo" value="1" id="remove_library_photo" class="rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]">
                        <span>Hapus foto perpustakaan</span>
                    </label>
                @endif
                @error('library_photo')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    {{-- Identitas Sekolah --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Sekolah</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Informasi utama yang tampil pada katalog dan kop laporan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="name">Nama Sekolah <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $schoolProfile->name) }}" class="{{ $inputClass }}" placeholder="Contoh: SMP Negeri 1 Nusantara" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="npsn">NPP</label>
                <input id="npsn" name="npsn" type="text" value="{{ old('npsn', $schoolProfile->npsn) }}" class="{{ $inputClass }}" placeholder="Contoh: 20201234">
                @error('npsn')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="level">Jenjang</label>
                <input id="level" name="level" type="text" value="{{ old('level', $schoolProfile->level) }}" class="{{ $inputClass }}" placeholder="SD / SMP / SMA / SMK" list="level-options">
                <datalist id="level-options">
                    <option value="SD"></option>
                    <option value="SMP"></option>
                    <option value="SMA"></option>
                    <option value="SMK"></option>
                    <option value="MI"></option>
                    <option value="MTs"></option>
                    <option value="MA"></option>
                </datalist>
                @error('level')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="address">Alamat</label>
                <textarea id="address" name="address" rows="2" class="{{ $inputClass }}" placeholder="Jalan, kelurahan, kecamatan, kota, provinsi">{{ old('address', $schoolProfile->address) }}</textarea>
                @error('address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    {{-- Kontak --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Kontak</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kanal komunikasi resmi perpustakaan/sekolah.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="{{ $labelClass }}" for="phone">Telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $schoolProfile->phone) }}" class="{{ $inputClass }}" placeholder="021-1234567">
                @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $schoolProfile->email) }}" class="{{ $inputClass }}" placeholder="perpustakaan@sekolah.sch.id">
                @error('email')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="website">Website</label>
                <input id="website" name="website" type="text" value="{{ old('website', $schoolProfile->website) }}" class="{{ $inputClass }}" placeholder="https://sekolah.sch.id">
                @error('website')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-3">
                <label class="{{ $labelClass }}" for="maps_url">Link Google Maps</label>
                <input id="maps_url" name="maps_url" type="url" value="{{ old('maps_url', $schoolProfile->maps_url) }}" class="{{ $inputClass }}" placeholder="https://maps.google.com/...">
                <p class="mt-1 text-[11px] text-[#808080]">Tempel tautan lokasi perpustakaan/sekolah dari Google Maps.</p>
                @error('maps_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    {{-- Penanggung Jawab --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Penanggung Jawab</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nama dan NIP untuk kop surat serta laporan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="principal_name">Kepala Sekolah</label>
                <input id="principal_name" name="principal_name" type="text" value="{{ old('principal_name', $schoolProfile->principal_name) }}" class="{{ $inputClass }}" placeholder="Nama kepala sekolah">
                @error('principal_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="principal_nip">NIP Kepala Sekolah</label>
                <input id="principal_nip" name="principal_nip" type="text" value="{{ old('principal_nip', $schoolProfile->principal_nip) }}" class="{{ $inputClass }}" placeholder="NIP">
                @error('principal_nip')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="head_librarian_name">Kepala Pustakawan</label>
                <input id="head_librarian_name" name="head_librarian_name" type="text" value="{{ old('head_librarian_name', $schoolProfile->head_librarian_name) }}" class="{{ $inputClass }}" placeholder="Nama kepala perpustakaan">
                @error('head_librarian_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="head_librarian_nip">NIP Kepala Pustakawan</label>
                <input id="head_librarian_nip" name="head_librarian_nip" type="text" value="{{ old('head_librarian_nip', $schoolProfile->head_librarian_nip) }}" class="{{ $inputClass }}" placeholder="NIP">
                @error('head_librarian_nip')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    {{-- Lainnya --}}
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Lainnya</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pengaturan tambahan untuk kios.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="kiosk_pin">PIN Kios</label>
                <input id="kiosk_pin" name="kiosk_pin" type="text" value="{{ old('kiosk_pin', $schoolProfile->kiosk_pin) }}" class="{{ $inputClass }}" placeholder="PIN untuk kios kunjungan">
                @error('kiosk_pin')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('school-profiles.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Profil' }}
        </button>
    </div>
</form>

<script>
    (function () {
        const input = document.getElementById('logo');
        const img = document.getElementById('logo-preview-img');
        const fallback = document.getElementById('logo-preview-fallback');
        const remove = document.getElementById('remove_logo');
        if (!input || !img || !fallback) return;

        let objectUrl = null;
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;
            img.classList.remove('hidden');
            fallback.classList.add('hidden');
            if (remove) remove.checked = false;
        });

        if (remove) {
            remove.addEventListener('change', function () {
                if (!this.checked) return;
                input.value = '';
                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
                img.src = '';
                img.classList.add('hidden');
                fallback.classList.remove('hidden');
            });
        }
    })();
    (function () {
        const input = document.getElementById('library_photo');
        const img = document.getElementById('library-photo-preview-img');
        const fallback = document.getElementById('library-photo-preview-fallback');
        const remove = document.getElementById('remove_library_photo');
        if (!input || !img || !fallback) return;

        let objectUrl = null;
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;
            img.classList.remove('hidden');
            fallback.classList.add('hidden');
            if (remove) remove.checked = false;
        });

        if (remove) {
            remove.addEventListener('change', function () {
                if (!this.checked) return;
                input.value = '';
                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
                img.src = '';
                img.classList.add('hidden');
                fallback.classList.remove('hidden');
            });
        }
    })();
</script>
