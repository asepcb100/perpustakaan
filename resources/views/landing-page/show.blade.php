@extends('layouts.landing')

@section('content')
@php
    $isMemberLoggedIn = auth('member')->check() || auth()->check();
    $fileUrl = $book['file_url'] ?? null;
    $isPdf = !empty($fileUrl) && (
        \Illuminate\Support\Str::contains(strtolower($fileUrl), '.pdf')
        || in_array($book['format'], ['pdf', 'digital', 'campuran'], true)
    );
@endphp

<div x-data="{ authModal: false }">
    <!-- ===================================================================== -->
    <!-- 1. HERO DETAIL BUKU: CLEAN EDITORIAL SPLIT LAYOUT                     -->
    <!-- ===================================================================== -->
    <section class="bg-[#FAFAF8] border-b border-slate-200/80 py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
            <!-- Breadcrumb -->
            <nav class="text-xs text-slate-500 mb-6 flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
                <a href="{{ route('landing-page.index') }}" class="hover:text-[#1E3A5F] transition">Home</a>
                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <a href="{{ route('landing-page.catalog') }}" class="hover:text-[#1E3A5F] transition">Katalog</a>
                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <a href="{{ route('landing-page.catalog', ['category' => $book['category']]) }}" class="hover:text-[#1E3A5F] transition">{{ $book['category'] }}</a>
                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-900 font-semibold truncate max-w-[220px] sm:max-w-md">{{ $book['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- KOLOM KIRI: Sampul + Tombol Aksi -->
                <div class="lg:col-span-4 xl:col-span-3 flex flex-col items-center lg:items-stretch">
                    <div class="w-56 sm:w-64 lg:w-full aspect-[3/4] rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-[0_18px_38px_rgba(15,23,42,0.12)]">
                        <img src="{{ $book['cover_url'] }}"
                             alt="{{ $book['title'] }}"
                             onerror="this.src='https://placehold.co/320x430/e2e8f0/475569?text=Sampul+Buku'"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Tombol Aksi di bawah Sampul -->
                    <div class="mt-4 w-56 sm:w-64 lg:w-full flex flex-col gap-2.5">
                        @if (!empty($fileUrl))
                            <a href="{{ route('landing-page.read', $book['id']) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs sm:text-sm font-semibold transition shadow-sm">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                {{ $isPdf ? 'Baca PDF' : 'Baca Dokumen Digital' }}
                            </a>

                            @if ($isMemberLoggedIn)
                                <a href="{{ $fileUrl }}" download target="_blank" rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1E3A5F] hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    {{ $isPdf ? 'Unduh PDF' : 'Buka Tautan Digital' }}
                                </a>
                            @else
                                <button type="button" @click="authModal = true"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1E3A5F] hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                    {{ $isPdf ? 'Unduh PDF' : 'Buka Tautan Digital' }}
                                </button>
                            @endif
                        @endif

                        <a href="https://wa.me/?text={{ rawurlencode($book['title'] . ' - ' . url()->current()) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition shadow-sm">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.12c-.24.68-1.4 1.3-1.93 1.38-.5.08-1.12.11-1.81-.11-.42-.13-.95-.31-1.63-.6-2.87-1.24-4.74-4.13-4.88-4.32-.14-.19-1.16-1.55-1.16-2.95s.73-2.09.99-2.38c.26-.29.57-.36.76-.36.19 0 .38 0 .55.01.18.01.41-.07.64.49.24.58.81 1.98.88 2.12.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.41.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.67.79 1.96.93.29.14.48.21.55.33.07.12.07.68-.17 1.36z"/>
                            </svg>
                            Bagikan ke WhatsApp
                        </a>

                        <a href="{{ route('landing-page.catalog') }}"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                            &larr; Kembali ke Katalog
                        </a>
                    </div>
                </div>

                <!-- KOLOM KANAN: Judul, Status, Sinopsis & Metadata Terstruktur -->
                <div class="lg:col-span-8 xl:col-span-9 space-y-6">
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                        <!-- Badge Format & Status -->
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $book['format'] === 'cetak' ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                @if ($book['format'] === 'cetak')
                                    Buku Cetak
                                @elseif ($book['format'] === 'campuran')
                                    Buku Cetak &amp; Digital
                                @else
                                    Buku Digital
                                @endif
                            </span>

                            @if ($book['category'])
                                <a href="{{ route('landing-page.catalog', ['category' => $book['category']]) }}"
                                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] border border-blue-200/70 hover:bg-blue-100 transition">
                                    {{ $book['category'] }}
                                </a>
                            @endif

                            @if ($book['total_copies'] > 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $book['available_copies'] > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-rose-50 text-rose-700 border border-rose-200/80' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $book['available_copies'] > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    @if ($book['is_reference'])
                                        Referensi (baca di tempat)
                                    @elseif ($book['available_copies'] > 0)
                                        Tersedia {{ $book['available_copies'] }}/{{ $book['total_copies'] }} eksemplar
                                    @else
                                        Sedang dipinjam ({{ $book['total_copies'] }})
                                    @endif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-50 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Tidak ada data eksemplar
                                </span>
                            @endif
                        </div>

                        <!-- Judul & Penulis -->
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            {{ $book['title'] }}
                            @if (!empty($book['edition']) && $book['edition'] !== '-')
                                <span class="text-slate-400 font-semibold text-xl sm:text-2xl">({{ $book['edition'] }})</span>
                            @endif
                        </h1>

                        <p class="mt-2 text-sm sm:text-base text-slate-600">
                            Oleh <span class="font-semibold text-slate-900">{{ $book['author'] }}</span>
                            @if (!empty($book['publisher']) && $book['publisher'] !== '-')
                                <span class="text-slate-400 mx-1.5">&bull;</span> {{ $book['publisher'] }} ({{ $book['year'] }})
                            @endif
                        </p>

                        <!-- Sinopsis -->
                        @if (!empty($book['description']) && $book['description'] !== '-')
                            <div class="mt-6 pt-6 border-t border-slate-100">
                                <h2 class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400 mb-2">Sinopsis / Deskripsi</h2>
                                <p class="text-sm sm:text-[15px] text-slate-700 leading-relaxed whitespace-pre-line">{{ $book['description'] }}</p>
                            </div>
                        @endif

                        <!-- Detail Buku (Definition List 2 Kolom - Tidak Ada Kartu Yatim) -->
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <h2 class="text-xs font-bold uppercase tracking-[0.12em] text-[#2563EB] mb-4">Informasi &amp; Detail Buku</h2>

                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-0 text-sm">
                                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                    <dt class="text-slate-500 shrink-0">Penerbit</dt>
                                    <dd class="font-semibold text-slate-900 text-right">{{ $book['publisher'] }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                    <dt class="text-slate-500 shrink-0">ISBN</dt>
                                    <dd class="font-semibold text-slate-900 font-mono text-right break-all">{{ $book['isbn'] ?: '-' }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                    <dt class="text-slate-500 shrink-0">Tahun / Edisi</dt>
                                    <dd class="font-semibold text-slate-900 text-right tabular-nums">
                                        {{ $book['year'] }}@if (!empty($book['edition']) && $book['edition'] !== '-') ({{ $book['edition'] }})@endif
                                    </dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                    <dt class="text-slate-500 shrink-0">Kategori</dt>
                                    <dd class="font-semibold text-slate-900 text-right">{{ $book['category'] }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                    <dt class="text-slate-500 shrink-0">Lokasi Rak</dt>
                                    <dd class="font-bold text-[#1E3A5F] text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200/80 text-xs">
                                            {{ $book['shelf_code'] }}
                                        </span>
                                    </dd>
                                </div>
                                @if (!empty($book['source_label']))
                                    <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100">
                                        <dt class="text-slate-500 shrink-0">Sumber</dt>
                                        <dd class="font-semibold text-slate-900 text-right">{{ $book['source_label'] }}</dd>
                                    </div>
                                @endif
                                @if (!empty($fileUrl))
                                    <div class="flex items-start justify-between gap-4 py-2.5 border-b border-slate-100 sm:col-span-2">
                                        <dt class="text-slate-500 shrink-0">Tautan {{ $isPdf ? 'PDF' : 'Digital' }}</dt>
                                        <dd class="text-right">
                                            <a href="{{ route('landing-page.read', $book['id']) }}"
                                               class="inline-flex items-center gap-1 font-semibold text-[#2563EB] hover:underline">
                                                {{ $isPdf ? 'Baca di Pembaca PDF' : 'Baca Dokumen Digital' }}
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                </svg>
                                            </a>
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    @if (!empty($fileUrl))
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#162D4A] rounded-3xl px-6 py-5 text-white shadow-sm">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-sky-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-bold">{{ $isPdf ? 'Baca dalam Pembaca PDF Khusus' : 'Baca Dokumen Digital' }}</h2>
                                    <p class="text-xs text-blue-200/80">Tampilan penuh dengan kontrol halaman, zoom, dan layar penuh.</p>
                                </div>
                            </div>
                            <a href="{{ route('landing-page.read', $book['id']) }}"
                               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#162D4A] text-xs font-bold hover:bg-blue-50 transition shrink-0">
                                Buka Pembaca
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @endif

                    <!-- Daftar Eksemplar Fisik -->
                    @if (!empty($book['copies']))
                        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-base font-bold text-slate-900">Daftar Eksemplar Fisik</h2>
                                <span class="text-xs text-slate-500">Total {{ count($book['copies']) }} ditampilkan</span>
                            </div>
                            <div class="overflow-x-auto rounded-2xl border border-slate-200/90 bg-white">
                                <table class="w-full text-left text-xs sm:text-sm">
                                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                                        <tr>
                                            <th class="py-3 px-4">Kode Barcode</th>
                                            <th class="py-3 px-4">Lokasi Rak</th>
                                            <th class="py-3 px-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($book['copies'] as $copy)
                                            <tr class="hover:bg-slate-50/60 transition">
                                                <td class="py-3 px-4 font-mono font-medium text-slate-800">{{ $copy['barcode'] }}</td>
                                                <td class="py-3 px-4 text-slate-600">{{ $book['shelf_code'] }}</td>
                                                <td class="py-3 px-4">
                                                    @if ($copy['status'] === 'Tersedia')
                                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                            Tersedia
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                            Sedang dipinjam
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- 2. REKOMENDASI BUKU LAINNYA                                           -->
    <!-- ===================================================================== -->
    @if (!empty($recommendedBooks))
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
                <div>
                    <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                        <span class="w-5 h-0.5 rounded-full bg-[#2563EB]"></span>
                        Koleksi Terkait
                    </span>
                    <h2 class="mt-2 text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight">Rekomendasi Buku Lainnya</h2>
                    <p class="text-sm text-slate-500 mt-1">Koleksi buku serupa dan pilihan populer yang mungkin Anda sukai.</p>
                </div>
                <a href="{{ route('landing-page.catalog', ['category' => $book['category']]) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:border-[#2563EB] text-xs sm:text-[13px] font-semibold text-slate-700 hover:text-[#2563EB] transition shrink-0">
                    Lihat Kategori {{ $book['category'] }} &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($recommendedBooks as $rec)
                    <a href="{{ route('landing-page.show', $rec['id']) }}"
                       class="group relative flex flex-col rounded-2xl bg-[#FAFAF8] border border-slate-200/90 p-3 sm:p-4 hover:bg-white hover:border-blue-300 hover:shadow-[0_12px_28px_rgba(15,23,42,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                        <!-- Sampul -->
                        <div class="relative rounded-xl overflow-hidden pt-5 px-4 flex justify-center items-end bg-white border border-slate-100">
                            <span class="absolute top-2 right-2 z-10 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide {{ $rec['format'] === 'cetak' ? ($rec['is_reference'] ? 'bg-emerald-700 text-white' : 'bg-[#1E3A5F] text-white') : 'bg-amber-100 text-amber-900 border border-amber-200' }}">
                                @if ($rec['format'] === 'cetak')
                                    {{ $rec['is_reference'] ? 'Referensi' : 'Cetak' }}
                                @elseif ($rec['format'] === 'campuran')
                                    PDF • Audio
                                @else
                                    {{ strtoupper($rec['format'] ?: 'Digital') }}
                                @endif
                            </span>

                            <div class="relative w-[78%] aspect-[3/4] rounded-t-md overflow-hidden shadow-[0_-4px_16px_rgba(15,23,42,0.14)] group-hover:scale-[1.03] origin-bottom transition-transform duration-300 bg-slate-100">
                                <img src="{{ $rec['cover_url'] }}"
                                     alt="{{ $rec['title'] }}"
                                     loading="lazy"
                                     onerror="this.src='https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-y-0 left-0 w-2 bg-gradient-to-r from-black/15 to-transparent"></div>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="flex flex-col flex-1 pt-3.5">
                            <h3 class="mt-2 text-[13px] sm:text-[15px] font-bold text-slate-900 group-hover:text-[#2563EB] transition line-clamp-2 leading-snug min-h-[2.5em]">
                                {{ $rec['title'] }}
                            </h3>

                            <p class="mt-1 text-[11px] sm:text-xs text-slate-500 truncate">{{ $rec['author'] }}</p>

                            <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-slate-200/70">
                                @if ($rec['format'] === 'cetak' && $rec['is_reference'])
                                    <span class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        Baca di tempat
                                    </span>
                                @elseif ($rec['format'] !== 'cetak')
                                    <span class="flex items-center gap-1.5 text-[11px] font-semibold text-[#2563EB]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        Baca online
                                    </span>
                                @elseif ($rec['available_copies'] > 0)
                                    <span class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        Tersedia {{ $rec['available_copies'] }}
                                    </span>
                                @else
                                    <span class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        Sedang dipinjam
                                    </span>
                                @endif
                                <span class="w-7 h-7 rounded-full bg-white border border-slate-200 group-hover:border-[#1E3A5F] group-hover:bg-[#1E3A5F] text-slate-500 group-hover:text-white flex items-center justify-center transition shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Modal Konfirmasi Registrasi / Login untuk Unduh PDF -->
    @if (!$isMemberLoggedIn)
        <div x-show="authModal" x-cloak
             @keydown.escape.window="authModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
            <!-- Backdrop -->
            <div x-show="authModal"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 @click="authModal = false"
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-[2px]"></div>

            <!-- Card Modal -->
            <div x-show="authModal"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="relative z-10 w-full max-w-md rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 text-center shadow-[0_24px_60px_rgba(15,23,42,0.25)]">

                <button type="button" @click="authModal = false" aria-label="Tutup"
                        class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="mx-auto w-14 h-14 rounded-2xl bg-[#1E3A5F] text-white flex items-center justify-center shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>

                <h3 id="auth-modal-title" class="mt-5 text-xl font-extrabold text-slate-900 tracking-tight">
                    Daftar atau Masuk Terlebih Dahulu
                </h3>
                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Untuk mengunduh {{ $isPdf ? 'PDF' : 'dokumen digital' }} buku <strong>{{ $book['title'] }}</strong>, silakan registrasi anggota baru atau masuk ke akun Anda.
                </p>

                <div class="mt-6 flex flex-col gap-2.5">
                    <a href="{{ route('member.register') }}"
                       class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-sm font-bold shadow-sm transition">
                        Daftar Anggota Baru
                    </a>
                    <a href="{{ route('login') }}"
                       class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                        Sudah Punya Akun? Masuk
                    </a>
                </div>

                <button type="button" @click="authModal = false"
                        class="mt-4 text-xs font-semibold text-slate-400 hover:text-slate-600 transition cursor-pointer">
                    Nanti saja
                </button>
            </div>
        </div>
    @endif
</div>
@endsection