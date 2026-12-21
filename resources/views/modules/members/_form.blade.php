@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $member->exists;
    $photoUrl = $member->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($member->photo_path) : null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4">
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Foto Anggota</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Unggah foto profil. Format JPG, PNG, atau WEBP maksimal 4 MB.</p>
        <div
            x-data="{
                preview: @js($photoUrl),
                remove: false,
                pick() { this.$refs.photoInput.click(); },
                onChange(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.remove = false;
                    this.preview = URL.createObjectURL(file);
                },
                clearPhoto() {
                    this.remove = true;
                    this.preview = null;
                    if (this.$refs.photoInput) {
                        this.$refs.photoInput.value = '';
                    }
                }
            }"
            class="flex flex-col gap-4 sm:flex-row sm:items-center"
        >
            <div class="h-24 w-24 shrink-0 overflow-hidden rounded-full border border-[#e5e5e5] bg-[#f7f7f7]">
                <template x-if="preview">
                    <img :src="preview" alt="Pratinjau foto anggota" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview">
                    <div class="flex h-full w-full items-center justify-center text-[#b8b8b8]">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    </div>
                </template>
            </div>
            <div class="min-w-0 flex-1">
                <input x-ref="photoInput" id="photo" name="photo" type="file" accept="image/*" @change="onChange($event)" class="hidden">
                <input type="hidden" name="remove_photo" :value="remove ? 1 : 0">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="pick()" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                        Ubah Foto
                    </button>
                    <button type="button" x-show="preview" x-cloak @click="clearPhoto()" class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-3 py-2 text-[12px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.2v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        Hapus
                    </button>
                </div>
                <p class="mt-2 text-[11px] text-[#909090]">Pratinjau tampil dalam lingkaran. Foto baru menggantikan foto lama saat disimpan.</p>
                @error('photo')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Anggota</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Data utama pemustaka terdaftar.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="name">Nama Lengkap <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $member->name) }}" class="{{ $inputClass }}" placeholder="Nama sesuai identitas" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="member_no">Nomor Anggota <span class="text-[#c0392b]">*</span></label>
                <input id="member_no" name="member_no" type="text" value="{{ old('member_no', $member->member_no) }}" class="{{ $inputClass }} font-mono" placeholder="AG-2026-0001" required>
                @error('member_no')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="member_type_id">Jenis Anggota <span class="text-[#c0392b]">*</span></label>
                <select id="member_type_id" name="member_type_id" class="{{ $inputClass }}" required>
                    <option value="">Pilih jenis anggota…</option>
                    @foreach ($memberTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('member_type_id', $member->member_type_id) === $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('member_type_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="kind">Kategori <span class="text-[#c0392b]">*</span></label>
                <select id="kind" name="kind" class="{{ $inputClass }}" required>
                    @foreach ($kinds as $kind)
                        <option value="{{ $kind->value }}" @selected(old('kind', $member->kind?->value) === $kind->value)>{{ $kind->label() }}</option>
                    @endforeach
                </select>
                @error('kind')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="gender">Jenis Kelamin</label>
                <select id="gender" name="gender" class="{{ $inputClass }}">
                    <option value="">—</option>
                    <option value="L" @selected(old('gender', $member->gender) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender', $member->gender) === 'P')>Perempuan</option>
                </select>
                @error('gender')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="nis_nip">NIS / NIP</label>
                <input id="nis_nip" name="nis_nip" type="text" value="{{ old('nis_nip', $member->nis_nip) }}" class="{{ $inputClass }}" placeholder="NIS siswa / NIP guru">
                @error('nis_nip')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="class_name">Kelas</label>
                <input id="class_name" name="class_name" type="text" value="{{ old('class_name', $member->class_name) }}" class="{{ $inputClass }}" placeholder="Contoh: VII-A">
                @error('class_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Kontak</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Informasi komunikasi anggota.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="phone">No. HP</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}" class="{{ $inputClass }}" placeholder="08xxxxxxxxxx">
                @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $member->email) }}" class="{{ $inputClass }}" placeholder="nama@sekolah.sch.id">
                @error('email')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="address">Alamat</label>
                <textarea id="address" name="address" rows="2" class="{{ $inputClass }}" placeholder="Alamat lengkap">{{ old('address', $member->address) }}</textarea>
                @error('address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="contact_person">Kontak Penanggung Jawab</label>
                <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person', $member->contact_person) }}" class="{{ $inputClass }}" placeholder="Untuk anggota kelompok / rombongan">
                @error('contact_person')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Kartu & Keanggotaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Identitas kartu, masa berlaku, dan status akun.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="rfid_uid">RFID UID</label>
                <input id="rfid_uid" name="rfid_uid" type="text" value="{{ old('rfid_uid', $member->rfid_uid) }}" class="{{ $inputClass }} font-mono" placeholder="04A1B2C301">
                @error('rfid_uid')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="barcode">Barcode <span class="font-normal text-[#909090]">• otomatis</span></label>
                <input id="barcode" name="barcode" type="text" value="{{ old('barcode', $member->barcode) }}" class="{{ $inputClass }} font-mono bg-[#f7f7f7] text-[#606060] cursor-not-allowed" placeholder="Otomatis terisi" readonly>
                @error('barcode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="qr_token">Token QR <span class="font-normal text-[#909090]">• otomatis</span></label>
                <input id="qr_token" name="qr_token" type="text" value="{{ old('qr_token', $member->qr_token) }}" class="{{ $inputClass }} font-mono bg-[#f7f7f7] text-[#606060] cursor-not-allowed" placeholder="Otomatis terisi" readonly>
                @error('qr_token')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="membership_expires_at">Berlaku Sampai</label>
                <input id="membership_expires_at" name="membership_expires_at" type="date" value="{{ old('membership_expires_at', $member->membership_expires_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('membership_expires_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="2" class="{{ $inputClass }}" placeholder="Catatan tambahan">{{ old('notes', $member->notes) }}</textarea>
                @error('notes')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2 flex flex-col gap-2 border-t border-[#efefef] pt-3">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_active', $member->is_active ?? true))>
                    <span class="text-[12px] text-[#0f0f0f]">Anggota aktif</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="hidden" name="is_group" value="0">
                    <input type="checkbox" name="is_group" value="1" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_group', $member->is_group ?? false))>
                    <span class="text-[12px] text-[#0f0f0f]">Anggota kelompok / rombongan</span>
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('members.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Anggota' }}
        </button>
    </div>
</form>
