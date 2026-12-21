@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $user->exists;
    $selectedRole = old('role', $user->role?->value ?? 'petugas');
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Informasi Akun</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Data identitas pengguna untuk masuk ke sistem.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="name">Nama Lengkap <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="{{ $inputClass }}" placeholder="Nama lengkap pengguna" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="email">Email <span class="text-[#c0392b]">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="{{ $inputClass }}" placeholder="nama@sekolah.sch.id" required>
                @error('email')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="phone">No. HP</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="{{ $inputClass }}" placeholder="08xxxxxxxxxx">
                @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Peran Pengguna</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pilih hak akses yang sesuai untuk akun ini.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($roles as $role)
                @php
                    $value = $role->value;
                    $isAdmin = $value === 'admin';
                @endphp
                <label class="relative block cursor-pointer">
                    <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" @checked($selectedRole === $value) required>
                    <div class="flex h-full items-start gap-3 rounded-xl border border-[#d8d8d8] bg-white p-3.5 pr-10 transition hover:border-[#E8604F]/60 hover:bg-[#fffaf9] peer-checked:border-[#C9402F] peer-checked:bg-[#fdf6f4] peer-checked:shadow-[0_0_0_1px_#C9402F] peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#E8604F]">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isAdmin ? 'bg-[#FEF3D6] text-[#C9402F]' : 'bg-[#E8F6F1] text-[#23866F]' }}">
                            @if ($isAdmin)
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            @endif
                        </span>
                        <div class="min-w-0">
                            <div class="text-[13px] font-semibold text-[#0f0f0f]">{{ $role->label() }}</div>
                            <p class="mt-0.5 text-[11px] leading-snug text-[#606060]">{{ $role->description() }}</p>
                        </div>
                    </div>
                    <span class="pointer-events-none absolute right-3.5 top-3.5 flex h-5 w-5 items-center justify-center rounded-full border border-[#cfcfcf] bg-white text-white transition peer-checked:border-[#C9402F] peer-checked:bg-[#C9402F]">
                        <svg class="h-3 w-3 opacity-0 transition-opacity peer-checked:opacity-100" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.42 0l-3-3a1 1 0 111.42-1.42l2.29 2.3 6.79-6.8a1 1 0 011.42 0z" clip-rule="evenodd"/></svg>
                    </span>
                </label>
            @endforeach
        </div>
        @error('role')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Keamanan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">{{ $isEdit ? 'Kosongkan password jika tidak ingin mengubahnya.' : 'Atur password untuk akun ini.' }}</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" x-data="{ showPassword: false, showConfirmation: false }">
            <div>
                <label class="{{ $labelClass }}" for="password">Password @if(!$isEdit)<span class="text-[#c0392b]">*</span>@endif</label>
                <div class="relative">
                    <input id="password" name="password" type="password" x-bind:type="showPassword ? 'text' : 'password'" class="{{ $inputClass }} pr-10" placeholder="{{ $isEdit ? 'Biarkan kosong jika tidak diubah' : 'Minimal 8 karakter' }}" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
                    <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex w-9 items-center justify-center text-[#909090] hover:text-[#606060]" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'" :aria-pressed="showPassword">
                        <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
                @error('password')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="password_confirmation">Konfirmasi Password @if(!$isEdit)<span class="text-[#c0392b]">*</span>@endif</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" x-bind:type="showConfirmation ? 'text' : 'password'" class="{{ $inputClass }} pr-10" placeholder="Ulangi password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
                    <button type="button" @click="showConfirmation = !showConfirmation" class="absolute inset-y-0 right-0 flex w-9 items-center justify-center text-[#909090] hover:text-[#606060]" :aria-label="showConfirmation ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'" :aria-pressed="showConfirmation">
                        <svg x-show="!showConfirmation" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg x-show="showConfirmation" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
            </div>
            <div class="sm:col-span-2 flex items-end pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_active', $user->is_active ?? true))>
                    <span class="text-[12px] text-[#0f0f0f]">Akun aktif (dapat masuk ke sistem)</span>
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
        </button>
    </div>
</form>
