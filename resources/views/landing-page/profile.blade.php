@extends('layouts.landing')

@php
    $initials = function (?string $name): string {
        $clean = trim(explode(',', (string) $name)[0]);
        $words = array_values(array_filter(preg_split('/\s+/', $clean), fn ($w) => $w !== '' && ! str_ends_with($w, '.')));
        $letters = array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2));
        return implode('', $letters) ?: 'P';
    };

    $avatarTones = [
        'from-[#1E3A5F] to-[#162D4A] text-white',
        'from-[#2563EB] to-[#1D4ED8] text-white',
        'from-emerald-600 to-teal-700 text-white',
        'from-slate-700 to-slate-900 text-white',
    ];

    $structuresList = collect($structures ?? [])->sortBy('sort_order')->values();
    $leader = $structuresList->first();
    $team = $structuresList->slice(1)->values();

    $fullAddress = ($school['address'] ?? '') . ', Kel. ' . ($school['village'] ?? '') . ', Kec. ' . ($school['district'] ?? '') . ', ' . ($school['city'] ?? '') . ', ' . ($school['province'] ?? '') . ' ' . ($school['postal_code'] ?? '');
    $mapsUrl = !empty($school['maps_url'])
        ? $school['maps_url']
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode(($school['name'] ?? '') . ' ' . ($school['city'] ?? ''));
    $coverUrl = $school['library_photo_url'] ?? null;
@endphp

@section('content')

<!-- ===================================================================== -->
<!-- 1. HERO PROFIL: CLEAN EDITORIAL LIGHT + FOTO PERPUSTAKAAN             -->
<!-- ===================================================================== -->
<section class="bg-white border-b border-slate-200/80 pt-8 pb-12 sm:pt-10 sm:pb-14">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <nav class="text-xs text-slate-500 mb-6 flex items-center gap-1.5" aria-label="Breadcrumb">
            <a href="{{ route('landing-page.index') }}" class="hover:text-[#1E3A5F] transition">Home</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            <span class="text-slate-900 font-semibold">Profil</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <!-- Teks -->
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                    <span class="w-5 h-0.5 rounded-full bg-[#2563EB]"></span>
                    Tentang Kami
                </span>
                <h1 class="mt-2.5 text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Profil
                    <span class="text-[#1E3A5F]">{{ $school['name'] }}</span>
                </h1>
                <p class="mt-4 text-sm sm:text-[15px] text-slate-600 max-w-lg leading-relaxed">
                    Ruang belajar dan membaca yang terbuka untuk seluruh pemustaka, dikelola oleh tim yang siap membantu Anda menemukan bacaan yang tepat.
                </p>

                <div class="mt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('landing-page.catalog') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-sm font-semibold shadow-sm transition">
                        Jelajahi Katalog
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                    <a href="#pengelola"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FAFAF8] border border-slate-200 hover:border-[#2563EB] hover:text-[#2563EB] text-slate-700 text-sm font-semibold transition">
                        Kenali Tim Kami
                    </a>
                </div>
            </div>

            <!-- Foto gedung/ruang perpustakaan -->
            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-xl group">
                    <div class="relative aspect-[4/3] rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/90 shadow-[0_18px_38px_rgba(15,23,42,0.10)]">
                        @if (!empty($coverUrl))
                            <img src="{{ $coverUrl }}" alt="Ruang perpustakaan {{ $school['name'] }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 text-slate-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                <p class="mt-2 text-xs font-semibold">Foto perpustakaan belum diunggah</p>
                            </div>
                        @endif
                        <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/30 to-transparent pointer-events-none"></div>
                    </div>

                    <!-- Kartu melayang: Jam layanan -->
                    <div class="absolute -left-2 sm:-left-5 bottom-5 z-20 flex items-center gap-2.5 rounded-2xl bg-white px-3.5 py-2.5 shadow-[0_12px_28px_rgba(15,23,42,0.12)] border border-slate-200/80">
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </span>
                        <span class="leading-tight">
                            <span class="block text-[11px] text-slate-500">Jadwal layanan</span>
                            <span class="block text-xs sm:text-sm font-bold text-slate-900 tabular-nums">{{ $school['hours_weekday'] }}</span>
                        </span>
                    </div>

                    <!-- Kartu melayang: Koleksi -->
                    <div class="absolute -right-2 sm:-right-4 top-5 z-20 flex items-center gap-2 rounded-2xl bg-[#1E3A5F] text-white px-3.5 py-2.5 shadow-lg">
                        <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                        <span class="text-xs font-bold">Layanan sesuai ketentuan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================================================================== -->
<!-- 2. KARTU IDENTITAS                                                    -->
<!-- ===================================================================== -->
<section class="bg-[#FAFAF8] py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <div class="rounded-3xl bg-white border border-slate-200/90 shadow-sm p-5 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-4">
                    @if (!empty($school['logo_url']))
                        <img src="{{ $school['logo_url'] }}" alt="{{ $school['name'] }}" class="w-16 h-16 rounded-2xl object-contain bg-[#FAFAF8] p-1.5 border border-slate-200 shrink-0">
                    @else
                        <div class="w-16 h-16 rounded-2xl bg-[#1E3A5F] text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $school['name'] }}</h2>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#1E3A5F] border border-blue-200/70">NPP {{ $school['npsn'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-start sm:items-end gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <img src="{{ asset('assets/img/logo_perpustakaan_nasional.png') }}" alt="Perpustakaan Nasional Republik Indonesia" class="h-9 w-auto object-contain">
                        <span class="hidden sm:block w-px h-8 bg-slate-200" aria-hidden="true"></span>
                        <img src="{{ asset('assets/img/logo_kemendikdasmen.png') }}" alt="Kementerian Pendidikan Dasar dan Menengah" class="h-9 w-auto object-contain">
                    </div>
                    @if (!empty($school['website']))
                        <a href="{{ $school['website'] }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-[#FAFAF8] hover:border-[#2563EB] hover:bg-white text-xs font-semibold text-slate-700 hover:text-[#2563EB] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                            Situs Resmi
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 pt-6">
                <!-- Alamat -->
                <div class="rounded-2xl bg-[#FAFAF8] border border-slate-200/80 p-5 flex flex-col">
                    <span class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-[#2563EB] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                    </span>
                    <p class="mt-3 text-sm font-bold text-slate-900">Alamat</p>
                    <p class="mt-1 text-xs sm:text-[13px] text-slate-600 leading-relaxed">{{ $fullAddress }}</p>
                    <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <iframe title="Peta lokasi {{ $school['name'] }}" src="https://www.google.com/maps?q={{ urlencode(($school['name'] ?? '') . ' ' . ($school['city'] ?? '')) }}&output=embed" class="h-36 w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-[#2563EB] hover:underline w-fit">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        Buka di Google Maps
                    </a>
                </div>

                <!-- Kontak -->
                <div class="rounded-2xl bg-[#FAFAF8] border border-slate-200/80 p-5 flex flex-col">
                    <span class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                    </span>
                    <p class="mt-3 text-sm font-bold text-slate-900">Kontak</p>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $school['phone'] ?? '') }}" class="mt-2 block rounded-xl bg-white border border-slate-200/80 px-3.5 py-2.5 text-xs sm:text-[13px] font-semibold text-slate-700 hover:border-[#2563EB] hover:text-[#2563EB] transition">{{ $school['phone'] }}</a>
                    <a href="mailto:{{ $school['email'] }}" class="mt-2 block rounded-xl bg-white border border-slate-200/80 px-3.5 py-2.5 text-xs sm:text-[13px] font-semibold text-slate-700 hover:border-[#2563EB] hover:text-[#2563EB] break-all transition">{{ $school['email'] }}</a>
                </div>

                <!-- Jam layanan -->
                <div class="rounded-2xl bg-[#FAFAF8] border border-slate-200/80 p-5 flex flex-col">
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                    <p class="mt-3 text-sm font-bold text-slate-900">Jam Layanan</p>
                    @if (!empty($school['hours_week']))
                        <dl class="mt-2 divide-y divide-slate-200/60 text-xs sm:text-[13px]">
                            @foreach ($school['hours_week'] as $hw)
                                <div class="flex justify-between gap-2 py-1.5"><dt class="text-slate-500">{{ $hw['label'] }}</dt><dd class="font-semibold text-slate-800 tabular-nums">{{ $hw['time'] }}</dd></div>
                            @endforeach
                        </dl>
                    @else
                        <dl class="mt-2 divide-y divide-slate-200/60 text-xs sm:text-[13px]">
                            <div class="flex justify-between gap-2 py-2"><dt class="text-slate-500">Senin - Kamis</dt><dd class="font-semibold text-slate-800 tabular-nums">{{ $school['hours_weekday'] }}</dd></div>
                            <div class="flex justify-between gap-2 py-2"><dt class="text-slate-500">Jumat</dt><dd class="font-semibold text-slate-800 tabular-nums">{{ $school['hours_friday'] }}</dd></div>
                            <div class="flex justify-between gap-2 py-2"><dt class="text-slate-500">Sabtu &amp; Minggu</dt><dd><span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200 text-[10px] font-bold uppercase">Tutup</span></dd></div>
                        </dl>
                    @endif
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                    <div class="shrink-0">
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                            <span class="w-4 h-0.5 rounded-full bg-[#2563EB]"></span>
                            Legalitas
                        </span>
                        <p class="mt-1.5 text-sm font-bold text-slate-900">Sertifikat NPP</p>
                        <p class="mt-1 text-xs text-slate-500 max-w-xs leading-relaxed">Nomor Pokok Perpustakaan terdaftar atas nama <span class="font-semibold text-slate-700">{{ $school['name'] ?? 'Perpustakaan' }}</span>.</p>
                        <a href="{{ asset('assets/img/sertifikan_npp.png') }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-[#FAFAF8] hover:border-[#2563EB] hover:bg-white text-xs font-semibold text-slate-700 hover:text-[#2563EB] transition">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            Lihat ukuran penuh
                        </a>
                    </div>
                    <a href="{{ asset('assets/img/sertifikan_npp.png') }}" target="_blank" rel="noopener" class="group block rounded-2xl border border-slate-200 bg-[#FAFAF8] p-2.5 shadow-sm hover:shadow-md hover:border-blue-300 transition max-w-md w-full">
                        <img src="{{ asset('assets/img/sertifikan_npp.png') }}" alt="Sertifikat NPP {{ $school['name'] ?? 'Perpustakaan' }}" class="w-full h-auto rounded-xl object-contain transition-transform duration-300 group-hover:scale-[1.01]">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================================================================== -->
<!-- 4. AJAKAN (CTA)                                                       -->
<!-- ===================================================================== -->
<section class="bg-white border-t border-slate-200/80 py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <div class="relative overflow-hidden rounded-3xl bg-[#1E3A5F] px-6 py-10 sm:px-12 sm:py-12 text-white shadow-sm">
            <div class="pointer-events-none absolute -right-16 -top-16 w-64 h-64 rounded-full bg-sky-400/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Siap mulai membaca?</h2>
                    <p class="mt-2 text-sm text-blue-100/85 max-w-md">Cari buku di katalog online atau datang langsung ke perpustakaan pada jam layanan.</p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('landing-page.catalog') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-blue-50 text-[#162D4A] text-sm font-bold transition">
                        Buka Katalog
                    </a>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 border border-white/20 hover:bg-white/20 text-white text-sm font-semibold transition">
                        Petunjuk Arah
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection