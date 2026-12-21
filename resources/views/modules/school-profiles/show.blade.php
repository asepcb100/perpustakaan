<x-app-layout>
    <x-slot name="title">Profil Sekolah</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="mb-1 inline-flex items-center gap-2 text-[11px] font-medium tracking-wide text-[#8a8a8a] uppercase">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C9402F]"></span> Modul data
                </p>
                <h1 class="text-[20px] font-extrabold leading-tight tracking-tight text-[#1a1a1a]">Profil Sekolah</h1>
                <p class="mt-1 text-[12px] text-[#6f6f6f]">Identitas resmi perpustakaan dan penanggung jawabnya.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg border border-[#e3e3e3] bg-white px-3 py-2 text-[12px] font-medium text-[#3a3a3a] hover:bg-[#f8f8f8]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Dashboard
                </a>
                @if ($schoolProfile)
                    <a href="{{ route('school-profiles.edit', $schoolProfile) }}" class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-3.5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Profil
                    </a>
                @endif
            </div>
        </div>

        @if (! $schoolProfile)
            <div class="max-w-7xl rounded-2xl border border-dashed border-[#d8d8d8] bg-white px-6 py-16 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFF4F2] text-[#C9402F]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                </div>
                <div class="text-[13px] font-semibold text-[#1a1a1a]">Belum ada profil sekolah</div>
                <div class="mt-1 text-[12px] text-[#6f6f6f]">Data profil sekolah belum tersedia pada sistem.</div>
            </div>
        @else
            @php
                $logo = $schoolProfile->logo_path;
                $initial = strtoupper(mb_substr($schoolProfile->name, 0, 1));
                $logoUrl = $logo
                    ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])
                        ? $logo
                        : (\Illuminate\Support\Str::startsWith($logo, 'storage/') || \Illuminate\Support\Str::startsWith($logo, 'assets/') || \Illuminate\Support\Str::startsWith($logo, 'images/')
                            ? asset($logo)
                            : asset('storage/'.ltrim($logo, '/'))))
                    : null;
            @endphp

            <div class="max-w-7xl space-y-4">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                    {{-- Kartu identitas --}}
                    <div class="lg:col-span-4 overflow-hidden rounded-2xl border border-[#e8e2dc] bg-[#FFFCFA]">
                        <div class="border-b border-[#eee6df] bg-gradient-to-b from-[#FFF3EF] to-transparent px-6 py-6">
                            <div class="mx-auto flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border border-[#eadfd8] bg-white shadow-sm ring-4 ring-white">
                                @if ($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="{{ $schoolProfile->name }}" class="h-full w-full object-contain p-2" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                    <span class="hidden h-full w-full items-center justify-center text-[34px] font-extrabold text-[#C9402F]" style="display:none">{{ $initial }}</span>
                                @else
                                    <span class="text-[34px] font-extrabold text-[#C9402F]">{{ $initial }}</span>
                                @endif
                            </div>
                            <div class="mt-4 text-center">
                                <h2 class="text-[18px] font-extrabold leading-snug tracking-tight text-[#1f1a18]">{{ $schoolProfile->name }}</h2>
                                <p class="mt-1 text-[11px] text-[#7a716d]">Profil resmi perpustakaan</p>
                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">
                                    @if ($schoolProfile->level)
                                        <span class="inline-flex rounded-full border border-[#eadfd8] bg-white px-2.5 py-1 text-[10px] font-semibold text-[#5f5551]">{{ $schoolProfile->level }}</span>
                                    @endif
                                    @if ($schoolProfile->npsn)
                                        <span class="inline-flex rounded-full bg-[#FCEAE7] px-2.5 py-1 text-[10px] font-semibold text-[#B94A3D]">NPP {{ $schoolProfile->npsn }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-4">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#9a8f8a]">Alamat</p>
                            <div class="mt-2 flex items-start gap-2.5 text-[12px] leading-relaxed text-[#4a4442]">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#FFF1EE] text-[#C9402F]">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </span>
                                <span>{{ $schoolProfile->address ?: 'Alamat belum diisi.' }}</span>
                            </div>
                            @if ($schoolProfile->maps_url)
                                <a href="{{ $schoolProfile->maps_url }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-medium text-[#C9402F] hover:underline">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                    Buka di Google Maps
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Detail --}}
                    <div class="lg:col-span-8 space-y-4">
                        <div class="rounded-2xl border border-[#e7e7e7] bg-white p-5">
                            <div class="mb-4 flex items-center gap-2">
                                <span class="h-5 w-1 rounded-full bg-[#C9402F]"></span>
                                <h3 class="text-[13px] font-semibold text-[#1a1a1a]">Kontak</h3>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="rounded-xl bg-[#faf8f7] p-3.5">
                                    <div class="flex items-center gap-2 text-[#8a807c]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                        <span class="text-[10px] font-semibold uppercase tracking-wide">Telepon</span>
                                    </div>
                                    <div class="mt-2 text-[13px] font-medium text-[#222]">{{ $schoolProfile->phone ?: '-' }}</div>
                                </div>
                                <div class="rounded-xl bg-[#faf8f7] p-3.5">
                                    <div class="flex items-center gap-2 text-[#8a807c]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                        <span class="text-[10px] font-semibold uppercase tracking-wide">Email</span>
                                    </div>
                                    <div class="mt-2 break-all text-[13px] font-medium text-[#222]">{{ $schoolProfile->email ?: '-' }}</div>
                                </div>
                                <div class="rounded-xl bg-[#faf8f7] p-3.5">
                                    <div class="flex items-center gap-2 text-[#8a807c]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/></svg>
                                        <span class="text-[10px] font-semibold uppercase tracking-wide">Website</span>
                                    </div>
                                    <div class="mt-2 break-all text-[13px] font-medium text-[#222]">
                                        @if ($schoolProfile->website)
                                            <a href="{{ $schoolProfile->website }}" target="_blank" rel="noopener" class="text-[#C9402F] hover:underline">{{ $schoolProfile->website }}</a>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                <div class="rounded-xl bg-[#faf8f7] p-3.5">
                                    <div class="flex items-center gap-2 text-[#8a807c]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <span class="text-[10px] font-semibold uppercase tracking-wide">Google Maps</span>
                                    </div>
                                    <div class="mt-2 break-all text-[13px] font-medium text-[#222]">
                                        @if ($schoolProfile->maps_url)
                                            <a href="{{ $schoolProfile->maps_url }}" target="_blank" rel="noopener" class="text-[#C9402F] hover:underline">Buka link</a>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-[#e7e7e7] bg-white p-5">
                            <div class="mb-4 flex items-center gap-2">
                                <span class="h-5 w-1 rounded-full bg-[#C9402F]"></span>
                                <h3 class="text-[13px] font-semibold text-[#1a1a1a]">Penanggung Jawab</h3>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="flex gap-3 rounded-xl border border-[#efefef] p-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFF1EE] text-[#C9402F]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 17.8"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wide text-[#9a8f8a]">Kepala Sekolah</div>
                                        <div class="mt-1 text-[13px] font-semibold text-[#1f1a18]">{{ $schoolProfile->principal_name ?: '-' }}</div>
                                        <div class="mt-0.5 text-[11px] text-[#7a716d]">NIP {{ $schoolProfile->principal_nip ?: '-' }}</div>
                                    </div>
                                </div>
                                <div class="flex gap-3 rounded-xl border border-[#efefef] p-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F3F1EF] text-[#5f5551]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wide text-[#9a8f8a]">Kepala Pustakawan</div>
                                        <div class="mt-1 text-[13px] font-semibold text-[#1f1a18]">{{ $schoolProfile->head_librarian_name ?: '-' }}</div>
                                        <div class="mt-0.5 text-[11px] text-[#7a716d]">NIP {{ $schoolProfile->head_librarian_nip ?: '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-[#e7e7e7] bg-white px-4 py-3.5">
                                <div class="text-[10px] font-semibold uppercase tracking-wide text-[#9a8f8a]">PIN Kios</div>
                                <div class="mt-1.5 flex items-center gap-2 text-[13px] font-medium text-[#1f1a18]">
                                    <svg class="h-4 w-4 text-[#C9402F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                    {{ $schoolProfile->kiosk_pin ?: 'Belum diatur' }}
                                </div>
                            </div>
                            <div class="rounded-xl border border-[#e7e7e7] bg-white px-4 py-3.5">
                                <div class="text-[10px] font-semibold uppercase tracking-wide text-[#9a8f8a]">Terakhir diperbarui</div>
                                <div class="mt-1.5 text-[13px] font-medium text-[#1f1a18]">{{ optional($schoolProfile->updated_at)->translatedFormat('d F Y, H:i') ?? '-' }}</div>
                            </div>
                        </div>

                        @php
                            $libraryPhotoUrl = $schoolProfile->library_photo_path
                                ? (\Illuminate\Support\Str::startsWith($schoolProfile->library_photo_path, ['http://', 'https://', '/'])
                                    ? $schoolProfile->library_photo_path
                                    : (\Illuminate\Support\Str::startsWith($schoolProfile->library_photo_path, 'storage/') || \Illuminate\Support\Str::startsWith($schoolProfile->library_photo_path, 'assets/') || \Illuminate\Support\Str::startsWith($schoolProfile->library_photo_path, 'images/')
                                        ? asset($schoolProfile->library_photo_path)
                                        : asset('storage/'.ltrim($schoolProfile->library_photo_path, '/'))))
                                : null;
                        @endphp
                        @if ($libraryPhotoUrl)
                            <div class="rounded-2xl border border-[#e7e7e7] bg-white p-5">
                                <div class="mb-3 flex items-center gap-2">
                                    <span class="h-5 w-1 rounded-full bg-[#C9402F]"></span>
                                    <h3 class="text-[13px] font-semibold text-[#1a1a1a]">Foto Perpustakaan</h3>
                                </div>
                                <img src="{{ $libraryPhotoUrl }}" alt="Foto Perpustakaan" class="w-full max-h-72 rounded-xl object-cover border border-[#e5e5e5]" onerror="this.style.display='none'">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </x-app-shell>
</x-app-layout>
