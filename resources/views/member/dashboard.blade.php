@extends('layouts.member')

@section('content')
@php
    $hour = (int) now()->timezone('Asia/Jakarta')->format('G');
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $dateFallback = now()->timezone('Asia/Jakarta')->translatedFormat('D, d M Y');
    $show = "query === '' || \$el.dataset.search.includes(query.toLowerCase())";
    $lastRead = $recentReads->first();
@endphp

<div class="px-3 sm:px-6 py-5 sm:py-6 space-y-5">
    {{-- Toast Notifikasi --}}
    @if (session('status'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3500)"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:translate-x-4"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-20 right-4 left-4 sm:left-auto z-[70] sm:max-w-sm rounded-2xl bg-slate-900 text-white shadow-2xl ring-1 ring-white/10 p-4 flex items-center gap-3"
            role="status"
            aria-live="polite"
        >
            <span class="w-8 h-8 shrink-0 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <p class="text-xs sm:text-sm font-medium flex-1">{{ session('status') }}</p>
            <button
                type="button"
                @click="show = false"
                class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition"
                aria-label="Tutup notifikasi"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- Hero Banner Compact + Quick Resume --}}
    <section class="relative overflow-hidden rounded-3xl bg-slate-900 text-white p-5 sm:p-7 shadow-xl shadow-slate-900/10">
        <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-blue-500/20 blur-2xl"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-16 w-52 h-52 rounded-full bg-indigo-500/20 blur-2xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div
                x-data="{
                    greet: @js($greet),
                    dateText: @js($dateFallback),
                    updateTime() {
                        const now = new Date();
                        const h = now.getHours();
                        this.greet = h < 11 ? 'Selamat pagi' : (h < 15 ? 'Selamat siang' : (h < 18 ? 'Selamat sore' : 'Selamat malam'));
                        this.dateText = new Intl.DateTimeFormat('id-ID', {
                            weekday: 'short',
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }).format(now);
                    }
                }"
                x-init="updateTime(); setInterval(() => updateTime(), 60000)"
                class="space-y-1.5 max-w-xl"
            >
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 text-[11px] font-medium text-blue-200 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span x-text="dateText">{{ $dateFallback }}</span> &bull; Akun Aktif
                </span>
                <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight">
                    <span x-text="greet">{{ $greet }}</span>, {{ $member->name }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300">
                    Siap melanjutkan bacaan atau menemukan buku digital baru hari ini?
                </p>
            </div>

            {{-- Kartu Mini: Lanjutkan Membaca --}}
            @if ($lastRead && $lastRead->book)
                <a
                    href="{{ route('member.books.show', $lastRead->book_id) }}"
                    class="group flex items-center gap-3.5 p-3 rounded-2xl bg-white/10 hover:bg-white/15 ring-1 ring-white/15 backdrop-blur-md transition w-full lg:w-auto lg:min-w-[300px] lg:max-w-sm"
                >
                    <div class="w-11 h-14 shrink-0 rounded-lg bg-slate-800 overflow-hidden ring-1 ring-white/20">
                        @if ($lastRead->book->cover_url)
                            <img src="{{ $lastRead->book->cover_url }}" alt="{{ $lastRead->book->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] uppercase tracking-wider font-semibold text-blue-300">Lanjutkan Membaca</div>
                        <div class="text-xs sm:text-sm font-bold text-white truncate">{{ $lastRead->book->title }}</div>
                        <div class="text-[11px] text-slate-300 truncate">{{ $lastRead->last_read_at?->diffForHumans() ?? '-' }}</div>
                    </div>
                    <span class="shrink-0 w-8 h-8 rounded-full bg-blue-500 group-hover:bg-blue-400 flex items-center justify-center text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>
            @else
                <a
                    href="{{ route('member.books.index') }}"
                    class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-full bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white shadow-lg shadow-blue-600/30 transition w-full sm:w-fit"
                >
                    Mulai Jelajahi Buku &rarr;
                </a>
            @endif
        </div>
    </section>

    {{-- Pencarian Khusus Mobile (karena input header tersembunyi di layar < md) --}}
    <div class="md:hidden">
        <div class="relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/>
            </svg>
            <input
                x-model="query"
                type="search"
                placeholder="Cari buku atau riwayat..."
                class="w-full h-11 pl-10 pr-4 rounded-2xl bg-white ring-1 ring-slate-200 text-xs outline-none focus:ring-2 focus:ring-blue-400 shadow-sm"
            >
        </div>
    </div>

    {{-- Ringkasan Statistik (2x2 di Mobile, 4 kolom di Desktop) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/70 shadow-sm">
            <div class="text-[11px] font-medium text-slate-500">Buku Tersedia</div>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums">{{ $booksOnline->count() }}</span>
                <span class="text-[10px] font-semibold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-md">Online</span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/70 shadow-sm">
            <div class="text-[11px] font-medium text-slate-500">Riwayat Baca</div>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums">{{ $recentReads->count() }}</span>
                <span class="text-[10px] font-semibold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded-md">Terakhir</span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/70 shadow-sm">
            <div class="text-[11px] font-medium text-slate-500">Status Anggota</div>
            <div class="mt-1 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="text-base sm:text-lg font-extrabold text-slate-900">Aktif</span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/70 shadow-sm">
            <div class="text-[11px] font-medium text-slate-500">Aktivitas Terakhir</div>
            <div class="mt-1 text-sm sm:text-base font-bold text-slate-900 truncate">
                {{ $lastRead?->last_read_at?->diffForHumans() ?? 'Belum ada' }}
            </div>
        </div>
    </div>

    {{-- Konten Utama --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        {{-- Buku Online Terbaru (Horizontal scroll di mobile, Grid rapi di tablet/desktop) --}}
        <section class="xl:col-span-8 space-y-3">
            <div class="flex items-center justify-between px-1">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Buku Online Terbaru</h2>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Geser atau pilih judul untuk mulai membaca.</p>
                </div>
                <a href="{{ route('member.books.index') }}" class="text-xs font-semibold text-blue-600 hover:underline shrink-0">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="flex sm:grid sm:grid-cols-3 lg:grid-cols-4 gap-3.5 overflow-x-auto pb-2 sm:pb-0 snap-x snap-mandatory -mx-3 px-3 sm:mx-0 sm:px-0">
                @forelse ($booksOnline as $b)
                    <a
                        href="{{ route('member.books.show', $b->id) }}"
                        data-search="{{ mb_strtolower($b->title.' '.$b->author) }}"
                        x-show="{{ $show }}"
                        class="group snap-start shrink-0 w-[148px] sm:w-auto flex flex-col rounded-2xl bg-white ring-1 ring-slate-200/70 overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition"
                    >
                        <div class="aspect-[3/4] bg-slate-100 relative overflow-hidden">
                            @if ($b->cover_url)
                                <img
                                    src="{{ $b->cover_url }}"
                                    alt="{{ $b->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition duration-300 group-hover:scale-105"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-blue-50 text-blue-300 text-xs">
                                    Tanpa cover
                                </div>
                            @endif
                        </div>
                        <div class="p-3 flex-1 flex flex-col justify-between">
                            <p class="text-xs font-bold text-slate-900 line-clamp-2 leading-snug">{{ $b->title }}</p>
                            <p class="text-[11px] text-slate-400 mt-1.5 line-clamp-1">{{ $b->author ?: 'Anonim' }}</p>
                        </div>
                    </a>
                @empty
                    <div class="w-full sm:col-span-full rounded-2xl bg-white ring-1 ring-slate-200/70 p-10 text-center text-xs text-slate-400">
                        Belum ada buku online tersedia.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Riwayat Baca Terakhir --}}
        <section class="xl:col-span-4 rounded-2xl bg-white p-4 sm:p-5 ring-1 ring-slate-200/70 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Riwayat Baca</h2>
                <a href="{{ route('member.history.index') }}" class="text-xs font-semibold text-blue-600 hover:underline shrink-0">
                    Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentReads as $r)
                    <a
                        href="{{ route('member.books.show', $r->book_id) }}"
                        data-search="{{ mb_strtolower($r->book->title ?? '') }}"
                        x-show="{{ $show }}"
                        class="group flex items-center gap-3 py-3 first:pt-1 last:pb-1"
                    >
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-slate-100 text-slate-600 group-hover:bg-blue-50 group-hover:text-blue-600 flex items-center justify-center transition text-xs font-bold">
                            {{ $loop->iteration }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-slate-900 truncate group-hover:text-blue-600 transition">
                                {{ $r->book->title ?? '-' }}
                            </p>
                            <p class="text-[11px] text-slate-400 truncate">
                                {{ $r->last_read_at ? $r->last_read_at->diffForHumans() : '-' }}
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-blue-600 transition">&rsaquo;</span>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada riwayat baca.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection