@extends('layouts.member')

@section('content')
@php
    $box = 'rounded-2xl bg-white p-5 sm:p-6 shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100';
@endphp

<div class="px-3 sm:px-6 py-6 space-y-5">
    {{-- Navigasi Kembali --}}
    <div class="flex items-center justify-between gap-3">
        <a
            href="{{ route('member.books.index') }}"
            class="inline-flex items-center gap-2 h-9 px-4 rounded-full bg-white ring-1 ring-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition"
        >
            &larr; Kembali ke Buku Online
        </a>

        @if ($history)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-violet-50 ring-1 ring-violet-100 text-[11px] font-medium text-violet-700">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Terakhir dibaca {{ $history->last_read_at?->diffForHumans() ?? '-' }}
            </span>
        @endif
    </div>

    {{-- Kontainer Utama Detail Buku --}}
    <section class="{{ $box }}">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Cover Buku --}}
            <div class="md:col-span-4 lg:col-span-3">
                <div class="aspect-[3/4] rounded-2xl bg-blue-50 ring-1 ring-slate-100 overflow-hidden flex items-center justify-center shadow-sm">
                    @if ($book->cover_url)
                        <img
                            src="{{ $book->cover_url }}"
                            alt="{{ $book->title }}"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <span class="text-blue-300 text-xs">Tidak ada cover</span>
                    @endif
                </div>
            </div>

            {{-- Informasi Buku --}}
            <div class="md:col-span-8 lg:col-span-9 min-w-0">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold">
                    {{ $book->category?->name ?? 'Umum' }}
                </span>

                <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    {{ $book->title }}
                </h1>
                <p class="mt-1.5 text-sm font-medium text-slate-500">
                    {{ $book->author ?: 'Penulis tidak diketahui' }}
                </p>

                {{-- Metadata Grid --}}
                <dl class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-xl bg-slate-50/80 ring-1 ring-slate-100 px-4 py-3">
                        <dt class="text-[11px] font-medium text-slate-400">Kategori</dt>
                        <dd class="mt-0.5 text-xs font-semibold text-slate-800 truncate">{{ $book->category?->name ?? 'Umum' }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50/80 ring-1 ring-slate-100 px-4 py-3">
                        <dt class="text-[11px] font-medium text-slate-400">Penerbit</dt>
                        <dd class="mt-0.5 text-xs font-semibold text-slate-800 truncate">{{ $book->publisher?->name ?? '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50/80 ring-1 ring-slate-100 px-4 py-3">
                        <dt class="text-[11px] font-medium text-slate-400">Tahun Terbit</dt>
                        <dd class="mt-0.5 text-xs font-semibold text-slate-800 tabular-nums">{{ $book->year ?? '-' }}</dd>
                    </div>
                </dl>

                {{-- Deskripsi --}}
                @if ($book->description)
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif

                {{-- Tombol Aksi --}}
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('member.books.read', $book->id) }}"
                        class="inline-flex items-center gap-2 h-11 px-6 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-500/25 hover:opacity-95 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Baca Online
                    </a>

                    @if ($book->file_url)
                        <a
                            href="{{ $book->file_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 h-11 px-5 rounded-full bg-white ring-1 ring-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition"
                        >
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            Buka Link File
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection