@extends('layouts.member')

@section('content')
    @php
        $photoUrl = $member->photo_path
            ? asset('storage/' . ltrim($member->photo_path, '/'))
            : ($member->avatar_url ?: null);
        $initials = collect(explode(' ', trim($member->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $expiresLabel = $member->membership_expires_at?->translatedFormat('d M Y') ?? 'Tidak ditentukan';
        $expired = $member->membership_expires_at && $member->membership_expires_at->isPast();

        $input = 'w-full h-11 px-4 rounded-xl bg-slate-50/70 ring-1 ring-slate-200 text-sm text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-blue-400 transition';
        $currentPhoto = $member->photo_path
            ? asset('storage/' . ltrim($member->photo_path, '/'))
            : ($member->avatar_url ?: null);
        $initialTab = $errors->has('current_password') || $errors->has('password') ? 'password' : 'profile';
    @endphp

    @if (session('status'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show" x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:translate-x-4"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-20 right-4 left-4 sm:left-auto z-[70] sm:max-w-sm rounded-2xl bg-slate-900 text-white shadow-2xl ring-1 ring-white/10 p-4 flex items-center gap-3"
            role="status" aria-live="polite">
            <span class="w-8 h-8 shrink-0 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </span>
            <p class="text-xs sm:text-sm font-medium flex-1">{{ session('status') }}</p>
            <button type="button" @click="show = false"
                class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition"
                aria-label="Tutup notifikasi">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div class="px-3 sm:px-6 py-5 sm:py-6 space-y-5 max-w-7xl mx-auto">
        {{-- Header Halaman --}}
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#1C1917] text-[15px] font-bold text-white shadow-inner overflow-hidden">
                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $member->name }}" class="h-full w-full object-cover">
                    @else
                        {{ $initials ?: 'AG' }}
                    @endif
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Profil Anggota</span>
                        <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $member->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-stone-100 text-stone-600 ring-1 ring-stone-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                            {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <h1 class="mt-0.5 text-[20px] font-bold leading-tight text-slate-900">{{ $member->name }}</h1>
                    <p class="mt-0.5 font-mono text-[12px] text-slate-500">
                        {{ $member->member_no }} - <span class="font-sans">{{ $member->kind?->label() ?? 'Anggota' }}</span>
                    </p>
                </div>
            </div>

            @if ($member->google_id)
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 ring-1 ring-emerald-200 text-xs font-semibold text-emerald-700 w-fit">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                    </svg>
                    Terhubung dengan Google
                </span>
            @endif
        </div>

        @if ($expired)
            <div class="flex items-center gap-2.5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-[12px] font-medium text-amber-800">
                <svg class="h-4 w-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                Masa berlaku keanggotaan telah berakhir pada {{ $expiresLabel }}. Silakan perbarui masa berlaku anggota.
            </div>
        @endif

        @include('components.member-profile-detail', ['member' => $member, 'portal' => 'member'])

        <section x-data="{ activeTab: @js($initialTab) }" class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 bg-slate-50/70 px-4 py-4 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-[14px] font-bold text-slate-900">Pengaturan Akun</h2>
                        <p class="mt-0.5 text-[12px] text-slate-500">Perbarui data pribadi, foto profil, dan kata sandi.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-slate-200/60 p-1 sm:w-auto">
                        <button type="button" @click="activeTab = 'profile'"
                            :class="activeTab === 'profile' ? 'bg-white text-blue-600 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg px-4 text-xs transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil
                        </button>
                        <button type="button" @click="activeTab = 'password'"
                            :class="activeTab === 'password' ? 'bg-white text-blue-600 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg px-4 text-xs transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            Kata Sandi
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'profile'" x-transition.opacity.duration.200ms class="p-5 sm:p-6">
                <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" class="space-y-5" x-data="{
                    previewUrl: @js($currentPhoto),
                    removePhoto: false,
                    onFileChange(event) {
                        const file = event.target.files[0];
                        if (!file) return;
                        if (this.previewUrl && this.previewUrl.startsWith('blob:')) URL.revokeObjectURL(this.previewUrl);
                        this.previewUrl = URL.createObjectURL(file);
                        this.removePhoto = false;
                    },
                    clearPhoto() {
                        if (this.previewUrl && this.previewUrl.startsWith('blob:')) URL.revokeObjectURL(this.previewUrl);
                        this.previewUrl = null;
                        this.removePhoto = true;
                        this.$refs.photoInput.value = '';
                    }
                }">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="remove_photo" :value="removePhoto ? '1' : '0'">
                    <input type="file" name="photo" x-ref="photoInput" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onFileChange">

                    <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center">
                        <div class="relative mx-auto h-20 w-20 shrink-0 sm:mx-0">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="{{ $member->name }}" class="h-20 w-20 rounded-full object-cover ring-4 ring-blue-50 shadow-md">
                            </template>
                            <template x-if="!previewUrl">
                                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 text-2xl font-extrabold text-white shadow-md ring-4 ring-blue-50">{{ $initials ?: 'A' }}</span>
                            </template>
                        </div>
                        <div class="min-w-0 flex-1 space-y-2 text-center sm:text-left">
                            <div>
                                <h3 class="truncate font-bold text-slate-900">{{ $member->name }}</h3>
                                <p class="truncate text-xs text-slate-500">{{ $member->email }}</p>
                            </div>
                            <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                                <button type="button" @click="$refs.photoInput.click()" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-blue-50 px-3.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    <span x-text="previewUrl ? 'Ubah Foto' : 'Upload Foto'"></span>
                                </button>
                                <button type="button" x-show="previewUrl" x-cloak @click="clearPhoto()" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-rose-50 px-3.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    Hapus
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-400">JPG, PNG, atau WEBP maks. 2 MB.</p>
                            @error('photo') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="{{ $input }}">
                            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Email</label>
                            <input type="email" value="{{ $member->email }}" disabled class="h-11 w-full cursor-not-allowed rounded-xl bg-slate-100 px-4 text-sm text-slate-500 ring-1 ring-slate-200">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">No. HP</label>
                            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="Contoh: 08123456789" class="{{ $input }}">
                            @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Asal</label>
                            <input type="text" name="origin" value="{{ old('origin', $member->origin) }}" class="{{ $input }}">
                            @error('origin') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Alamat</label>
                            <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap Anda" class="w-full resize-none rounded-xl bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none ring-1 ring-slate-200 transition focus:bg-white focus:ring-2 focus:ring-blue-400">{{ old('address', $member->address) }}</textarea>
                            @error('address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-full bg-gradient-to-r from-blue-600 to-blue-500 px-7 text-xs font-semibold text-white shadow-lg shadow-blue-500/20 transition hover:opacity-95 sm:w-auto">Simpan Profil</button>
                    </div>
                </form>
            </div>

            <div x-show="activeTab === 'password'" x-cloak x-transition.opacity.duration.200ms class="p-5 sm:p-6">
                <form method="POST" action="{{ route('member.profile.password') }}" class="max-w-lg space-y-4">
                    @csrf
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="font-bold text-slate-900">Ubah Kata Sandi</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Pastikan akun Anda menggunakan kata sandi yang kuat dan unik.</p>
                    </div>

                    <div x-data="{ show: false }">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="current_password" required class="{{ $input }} pr-11">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-600" :aria-label="show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Kata Sandi Baru</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" required class="{{ $input }} pr-11">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-600" :aria-label="show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" required class="{{ $input }} pr-11">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-600" :aria-label="show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 sm:justify-start">
                        <button type="submit" class="h-11 w-full rounded-full bg-rose-600 px-7 text-xs font-semibold text-white shadow-md shadow-rose-500/20 transition hover:bg-rose-700 sm:w-auto">Ubah Kata Sandi</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
