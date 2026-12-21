@extends('layouts.landing')

@section('content')
<div x-data="homePageApp()">

<!-- ===================================================================== -->
<!-- 1. HERO SECTION: CLEAN EDITORIAL LIGHT + PENCARIAN + ILUSTRASI        -->
<!-- ===================================================================== -->
<section class="bg-white border-b border-slate-200/80 pt-10 pb-14 sm:pt-14 sm:pb-16 lg:pt-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <!-- Kolom Kiri: Eyebrow, Headline, Subheadline, Search Form -->
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-[11px] sm:text-xs font-semibold text-[#1E3A5F]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Sistem Inventaris Buku
                </span>

                <h1 class="mt-5 text-3xl sm:text-4xl lg:text-[48px] font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                    Inventaris dan katalog<br>
                    <span class="text-[#1E3A5F]">perpustakaan</span>
                </h1>

                <p class="mt-4 text-[15px] sm:text-[17px] text-slate-600 max-w-lg leading-relaxed">
                    Temukan koleksi buku, cek ketersediaan, dan lihat informasi eksemplar sesuai data di sistem.
                    <span class="font-semibold text-slate-900">Cepat, jelas, dan terpusat.</span>
                </p>

                <!-- Search Bar Clean -->
                <form action="{{ route('landing-page.catalog') }}" method="GET"
                      class="mt-7 max-w-xl bg-[#FAFAF8] p-1.5 pl-4 rounded-2xl border border-slate-200/90 shadow-sm focus-within:bg-white focus-within:border-[#2563EB] focus-within:ring-4 focus-within:ring-blue-50 flex items-center gap-2 transition">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text"
                           name="q"
                           placeholder="Cari judul, penulis, ISBN, atau penerbit..."
                           aria-label="Cari buku"
                           class="w-full py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent">
                    <button type="submit"
                            class="px-5 sm:px-6 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs sm:text-sm font-semibold transition shrink-0 cursor-pointer">
                        Cari
                    </button>
                </form>

                <!-- Pencarian Populer Pills -->
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-400 font-medium mr-1">Populer:</span>
                    @foreach ([
                        ['label' => 'Matematika', 'params' => ['q' => 'Matematika']],
                        ['label' => 'English', 'params' => ['q' => 'English']],
                        ['label' => 'IPAS', 'params' => ['q' => 'IPAS']],
                        ['label' => 'Laskar Pelangi', 'params' => ['q' => 'Laskar Pelangi']],
                        ['label' => 'Buku Digital', 'params' => ['format' => 'digital']],
                    ] as $pill)
                        <a href="{{ route('landing-page.catalog', $pill['params']) }}"
                           class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-slate-600 hover:bg-[#1E3A5F] hover:border-[#1E3A5F] hover:text-white transition">
                            {{ $pill['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Kolom Kanan: Gambar PNG dalam Card Lembut -->
            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="relative w-full max-w-xl">
                    <div class="relative rounded-3xl bg-gradient-to-br from-blue-50/80 via-[#FAFAF8] to-slate-100 border border-slate-200/80 p-4 sm:p-6 shadow-[0_18px_38px_rgba(15,23,42,0.06)]">
                        <img src="{{ asset('assets/img/hero.png') }}"
                             alt="Ilustrasi perpustakaan"
                             class="relative z-10 w-full h-auto object-contain select-none drop-shadow-[0_16px_28px_rgba(15,23,42,0.16)]">
                    </div>

                    <!-- Kartu Info 1 (kiri atas): Koleksi Digital -->
                    <div class="absolute top-4 -left-2 sm:-left-5 z-20 flex items-center gap-2.5 rounded-2xl bg-white border border-slate-200/90 px-3.5 py-2.5 shadow-[0_12px_28px_rgba(15,23,42,0.10)]">
                        <span class="w-8 h-8 rounded-xl bg-[#1E3A5F] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <p class="text-[11px] sm:text-xs font-bold text-slate-900">Buku Digital SIBI</p>
                            <p class="text-[10px] sm:text-[11px] text-slate-500">Akses 24 jam online</p>
                        </div>
                    </div>

                    <!-- Kartu Info 2 (kanan bawah): Peminjaman hari ini -->
                    <div class="absolute bottom-4 -right-2 sm:-right-4 z-20 flex items-center gap-2.5 rounded-2xl bg-white border border-slate-200/90 px-3.5 py-2.5 shadow-[0_12px_28px_rgba(15,23,42,0.10)]">
                        <span class="relative w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                            <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                        </span>
                        <div class="leading-tight">
                            <p class="text-sm sm:text-base font-extrabold text-slate-900 tabular-nums">{{ number_format($todayStats['loans_today'] ?? 0, 0, ',', '.') }} <span class="text-[11px] font-semibold text-slate-500">buku</span></p>
                            <p class="text-[10px] sm:text-[11px] text-slate-500">dipinjam hari ini</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===================================================================== -->
<!-- 2. BENTO STATS BAR: BERSIH & TERSTRUKTUR                              -->
<!-- ===================================================================== -->
<section class="bg-[#FAFAF8] py-10 sm:py-12">
    @php
        $statCards = [
            [
                'value' => $todayStats['visits_today'] ?? 0,
                'label' => 'Kunjungan',
                'sub'   => 'hari ini',
                'chip'  => 'bg-blue-50 text-[#2563EB] border-blue-100',
                'icon'  => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
                'live'  => true,
            ],
            [
                'value' => $todayStats['loans_today'] ?? 0,
                'label' => 'Peminjaman',
                'sub'   => 'hari ini',
                'chip'  => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                'icon'  => 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
                'live'  => true,
            ],
            [
                'value' => $todayStats['total_titles'] ?? 0,
                'label' => 'Judul buku',
                'sub'   => 'di katalog',
                'chip'  => 'bg-amber-50 text-amber-600 border-amber-100',
                'icon'  => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
                'live'  => false,
            ],
            [
                'value' => $todayStats['available_copies'] ?? 0,
                'label' => 'Eksemplar',
                'sub'   => 'siap dipinjam',
                'chip'  => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                'icon'  => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z',
                'live'  => false,
            ],
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <!-- Judul kecil + tanggal -->
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <p class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-800">
                <span class="relative flex w-2 h-2">
                    <span class="absolute inline-flex w-full h-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span>
                    <span class="relative inline-flex w-2 h-2 rounded-full bg-emerald-500"></span>
                </span>
                Ringkasan Aktivitas Perpustakaan
            </p>
            <p class="text-[11px] sm:text-xs font-medium text-slate-500">
                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
            @foreach ($statCards as $stat)
                <div x-data="countUp({{ (int) $stat['value'] }})" x-init="start($el)"
                     class="rounded-3xl bg-white border border-slate-200/90 p-4 sm:p-5 hover:border-slate-300 hover:shadow-sm transition">
                    <div class="flex items-start justify-between">
                        <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl border flex items-center justify-center {{ $stat['chip'] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                            </svg>
                        </span>
                        @if ($stat['live'])
                            <span class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">Hari ini</span>
                        @endif
                    </div>
                    <p class="mt-4 text-2xl sm:text-[30px] leading-none font-extrabold tracking-tight text-slate-900 tabular-nums" x-text="display">
                        {{ number_format($stat['value'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs sm:text-[13px] font-semibold text-slate-700">{{ $stat['label'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $stat['sub'] }}</p>
                </div>
            @endforeach

            <!-- Kartu Sorotan: Koleksi Digital SIBI -->
            <a href="{{ route('landing-page.catalog', ['format' => 'digital']) }}"
               x-data="countUp({{ (int) ($todayStats['digital_titles'] ?? 0) }})" x-init="start($el)"
               class="group relative col-span-2 lg:col-span-1 overflow-hidden rounded-3xl bg-[#1E3A5F] hover:bg-[#162D4A] p-4 sm:p-5 text-white shadow-sm transition">
                <div class="flex items-start justify-between">
                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </span>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-white group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                    </svg>
                </div>
                <p class="mt-4 text-2xl sm:text-[30px] leading-none font-extrabold tracking-tight tabular-nums" x-text="display">
                    {{ number_format($todayStats['digital_titles'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs sm:text-[13px] font-bold text-white">Koleksi Digital SIBI</p>
                <p class="text-[11px] text-blue-200">Baca sekarang &rarr;</p>
            </a>
        </div>
    </div>
</section>

<!-- ===================================================================== -->
<!-- 3. SECTION "BUKU TERPOPULER": FILTER TAB + HOVER 3D COVER             -->
<!-- ===================================================================== -->
<section id="buku-terpopuler" class="bg-white border-t border-slate-200/80 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">

        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                    <span class="w-5 h-0.5 rounded-full bg-[#2563EB]"></span>
                    Koleksi Pilihan
                </span>
                <h2 class="mt-2 text-2xl sm:text-[32px] font-extrabold text-slate-900 tracking-tight leading-tight">
                    Buku Terpopuler
                </h2>
                <p class="text-sm text-slate-500 mt-1.5 max-w-md">
                    Paling sering dipinjam dan dibaca bulan ini.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <!-- Tab Filter Format -->
                <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200/70" role="tablist" aria-label="Filter format buku">
                    <template x-for="tab in tabs" :key="tab.value">
                        <button type="button" role="tab"
                                @click="activeTab = tab.value"
                                :aria-selected="activeTab === tab.value"
                                :class="activeTab === tab.value ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                class="px-3.5 sm:px-4 py-1.5 rounded-lg text-xs sm:text-[13px] font-semibold transition cursor-pointer">
                            <span x-text="tab.label"></span>
                            <span class="ml-1 text-[10px] font-bold text-slate-400" x-text="countFor(tab.value)"></span>
                        </button>
                    </template>
                </div>

                <a href="{{ route('landing-page.catalog') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs sm:text-[13px] font-semibold transition">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Grid Kartu Buku -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <template x-for="(book, i) in filteredBooks" :key="book.id">
                <a :href="bookUrl(book)"
                   class="group relative flex flex-col rounded-3xl bg-[#FAFAF8] border border-slate-200/90 p-3 sm:p-4 hover:bg-white hover:border-blue-300/90 hover:shadow-[0_18px_38px_rgba(15,23,42,0.10)] transition-all duration-300">

                    <!-- Area Sampul dengan Animasi Hover 3D Lift + Shine -->
                    <div class="relative rounded-2xl overflow-hidden pt-6 pb-4 px-4 flex justify-center items-end bg-gradient-to-b from-white to-slate-100/90 border border-slate-100 group-hover:from-blue-50/60 group-hover:to-slate-100 transition-colors duration-300">
                        <!-- Peringkat -->
                        <span class="absolute top-2.5 left-2.5 z-20 w-7 h-7 rounded-lg bg-white/95 backdrop-blur-sm border border-slate-200/80 text-[11px] font-extrabold text-slate-800 flex items-center justify-center shadow-sm"
                              x-text="'#' + (i + 1)"></span>
                        <!-- Format -->
                        <span class="absolute top-2.5 right-2.5 z-20 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide shadow-sm"
                              :class="formatChip(book)"
                              x-text="formatLabel(book)"></span>

                        <div class="relative w-[76%] aspect-[3/4] rounded-lg overflow-hidden bg-slate-200 shadow-[0_10px_22px_rgba(15,23,42,0.18)] group-hover:-translate-y-2.5 group-hover:-rotate-2 group-hover:scale-[1.06] group-hover:shadow-[0_22px_36px_rgba(15,23,42,0.28)] transition-all duration-500 ease-out">
                            <img :src="book.cover_url"
                                 :alt="book.title"
                                 loading="lazy"
                                 onerror="this.src='https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                            <div class="pointer-events-none absolute inset-y-0 left-0 w-2.5 bg-gradient-to-r from-black/25 via-white/10 to-transparent"></div>
                            <div class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out bg-gradient-to-r from-transparent via-white/35 to-transparent skew-x-[-20deg]"></div>
                        </div>
                    </div>

                    <!-- Info Buku -->
                    <div class="flex flex-col flex-1 pt-3.5 px-0.5">
                        <h3 class="text-[13px] sm:text-[15px] font-bold text-slate-900 group-hover:text-[#2563EB] transition line-clamp-2 leading-snug min-h-[2.5em]"
                            x-text="book.title"></h3>

                        <p class="mt-1 text-[11px] sm:text-xs text-slate-500 truncate" x-text="book.author"></p>

                        <!-- Footer kartu: status ketersediaan -->
                        <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-slate-200/70">
                            <span class="flex items-center gap-1.5 text-[11px] font-semibold"
                                  :class="statusClass(book)">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                <span x-text="statusLabel(book)"></span>
                            </span>
                            <span class="w-7 h-7 rounded-full bg-white border border-slate-200 group-hover:border-[#1E3A5F] group-hover:bg-[#1E3A5F] text-slate-500 group-hover:text-white flex items-center justify-center transition-all duration-300 group-hover:translate-x-0.5 shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            </template>
        </div>

        <!-- Keadaan kosong -->
        <div x-show="filteredBooks.length === 0" x-cloak
             class="rounded-3xl border-2 border-dashed border-slate-200 py-14 text-center">
            <p class="text-sm font-semibold text-slate-600">Belum ada buku populer untuk format ini.</p>
            <a href="{{ route('landing-page.catalog') }}" class="mt-2 inline-block text-xs font-semibold text-[#2563EB] hover:underline">Jelajahi katalog lengkap &rarr;</a>
        </div>
    </div>
</section>

<!-- ===================================================================== -->
<!-- 4. SECTION FAQ ACCORDION + KARTU PANDUAN                              -->
<!-- ===================================================================== -->
<section id="faq" class="bg-[#FAFAF8] py-14 sm:py-20 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Kolom Kiri: Accordion FAQ -->
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                    <span class="w-5 h-0.5 rounded-full bg-[#2563EB]"></span>
                    Pusat Bantuan
                </span>
                <h2 class="mt-2 text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight mb-6">
                    Pertanyaan yang Sering Diajukan
                </h2>

                <div class="space-y-3">
                    <template x-for="(faq, idx) in faqs" :key="idx">
                        <div class="rounded-2xl bg-white border border-slate-200/90 px-4 sm:px-5 py-4 transition"
                             :class="openFaq === idx ? 'border-blue-300 shadow-sm' : 'hover:border-slate-300'">
                            <button type="button"
                                    @click="openFaq = (openFaq === idx ? null : idx)"
                                    class="w-full flex items-center justify-between gap-4 text-left text-xs sm:text-sm font-semibold text-slate-800 hover:text-[#2563EB] transition cursor-pointer">
                                <span x-text="faq.question"></span>
                                <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                     :class="openFaq === idx ? 'rotate-180 text-[#2563EB]' : ''"
                                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            <div x-show="openFaq === idx" x-cloak x-transition
                                 class="mt-3 pt-3 border-t border-slate-100 text-xs sm:text-[13px] text-slate-600 leading-relaxed pr-4"
                                 x-text="faq.answer">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Panduan Singkat & CTA -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                    <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 text-[#2563EB] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Butuh referensi tugas atau bacaan?</h3>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Telusuri seluruh koleksi cetak berdasarkan rak dan kategori, atau langsung baca buku digital SIBI tanpa perlu login.
                    </p>

                    <div class="mt-6 space-y-2.5">
                        <a href="{{ route('landing-page.catalog') }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs sm:text-sm font-semibold transition">
                            Buka Katalog Lengkap
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('landing-page.profile') }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-[#FAFAF8] hover:bg-white hover:border-[#2563EB] hover:text-[#2563EB] text-slate-700 text-xs sm:text-sm font-semibold transition">
                            Lihat Profil &amp; Jam Layanan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
    // Animasi angka naik dari 0 saat kartu terlihat di layar
    function countUp(target) {
        return {
            display: new Intl.NumberFormat('id-ID').format(target),
            start(el) {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
                this.display = '0';
                const io = new IntersectionObserver((entries) => {
                    if (!entries[0].isIntersecting) return;
                    io.disconnect();
                    const duration = 1200, t0 = performance.now();
                    const tick = (now) => {
                        const p = Math.min((now - t0) / duration, 1);
                        const eased = 1 - Math.pow(1 - p, 3);
                        this.display = new Intl.NumberFormat('id-ID').format(Math.round(target * eased));
                        if (p < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                }, { threshold: 0.4 });
                io.observe(el);
            }
        }
    }

    function homePageApp() {
        return {
            openFaq: 0,
            books: @json($books ?? []),
            faqs: @json($faqs ?? []),

            activeTab: 'semua',
            tabs: [
                { value: 'semua',   label: 'Semua' },
                { value: 'cetak',   label: 'Cetak' },
                { value: 'digital', label: 'Digital' },
            ],

            get popularBooks() {
                return this.books.filter(b => b.is_popular);
            },

            get filteredBooks() {
                if (this.activeTab === 'semua') return this.popularBooks;
                if (this.activeTab === 'cetak') return this.popularBooks.filter(b => b.format === 'cetak');
                return this.popularBooks.filter(b => b.format !== 'cetak');
            },

            countFor(tab) {
                if (tab === 'semua') return this.popularBooks.length;
                if (tab === 'cetak') return this.popularBooks.filter(b => b.format === 'cetak').length;
                return this.popularBooks.filter(b => b.format !== 'cetak').length;
            },

            formatLabel(book) {
                if (book.format === 'cetak') return 'Cetak';
                if (book.format === 'campuran') return 'PDF • Audio';
                return (book.format || 'Digital').toUpperCase();
            },

            formatChip(book) {
                return book.format === 'cetak'
                    ? 'bg-[#1E3A5F] text-white'
                    : 'bg-amber-100 text-amber-900 border border-amber-200';
            },

            statusLabel(book) {
                if (book.format !== 'cetak') return 'Baca online';
                return book.available_copies > 0 ? 'Tersedia ' + book.available_copies : 'Sedang dipinjam';
            },

            statusClass(book) {
                if (book.format !== 'cetak') return 'text-[#2563EB]';
                return book.available_copies > 0 ? 'text-emerald-600' : 'text-slate-400';
            },

            bookUrl(book) {
                const key = book.slug || book.id;
                return "{{ url('/katalog') }}/" + key;
            }
        }
    }
</script>
@endpush