@extends('layouts.member')

@section('content')
@php
    $box = 'rounded-2xl bg-white p-5 shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100';
@endphp

<div class="px-3 sm:px-6 py-6 space-y-5">
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Buku Online</h1>
            <p class="mt-1 text-sm text-slate-500">Jelajahi dan baca koleksi buku digital perpustakaan.</p>
        </div>

        <form method="GET" action="{{ route('member.books.index') }}" class="flex items-center gap-2 w-full md:w-auto">
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Cari judul / penulis..."
                class="h-10 px-4 w-full md:w-72 rounded-full bg-white ring-1 ring-slate-200 text-[13px] outline-none focus:ring-2 focus:ring-blue-400 transition"
            >
            <button
                type="submit"
                class="shrink-0 h-10 px-5 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-500/20 hover:opacity-95 transition"
            >
                Cari
            </button>
            @if (filled($q))
                <a
                    href="{{ route('member.books.index') }}"
                    class="shrink-0 h-10 px-4 inline-flex items-center rounded-full ring-1 ring-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
                >
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Kontainer Grid Buku --}}
    <section class="{{ $box }}">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-bold text-slate-900">
                @if (filled($q))
                    Hasil pencarian "{{ $q }}"
                @else
                    Semua Koleksi
                @endif
            </h2>
            <span class="text-xs text-slate-500 tabular-nums">
                {{ $books->total() }} buku
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5 gap-4">
            @forelse ($books as $b)
                <a
                    href="{{ route('member.books.show', $b->id) }}"
                    class="group block rounded-2xl bg-white ring-1 ring-slate-100 overflow-hidden transition hover:-translate-y-0.5 hover:shadow-lg"
                >
                    <div class="aspect-[3/4] bg-blue-50 flex items-center justify-center overflow-hidden">
                        @if ($b->cover_url)
                            <img
                                src="{{ $b->cover_url }}"
                                alt="{{ $b->title }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition group-hover:scale-105"
                            >
                        @else
                            <span class="text-blue-300 text-xs">Tidak ada cover</span>
                        @endif
                    </div>
                    <div class="p-3">
                        <p class="text-xs font-semibold text-slate-900 line-clamp-2">{{ $b->title }}</p>
                        <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">{{ $b->author ?: 'Penulis tidak diketahui' }}</p>
                        <span class="inline-block mt-2 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-medium">
                            {{ $b->category?->name ?? 'Umum' }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-sm font-semibold text-slate-700">Buku tidak ditemukan</p>
                    <p class="mt-1 text-xs text-slate-400">
                        @if (filled($q))
                            Coba gunakan kata kunci judul atau penulis yang lain.
                        @else
                            Belum ada koleksi buku online yang tersedia saat ini.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        @if ($books->hasPages())
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif
    </section>
</div>
@endsection