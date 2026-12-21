@extends('layouts.member')

@section('content')
@php
    $box = 'rounded-2xl bg-white p-5 sm:p-6 shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100';
@endphp

<div class="px-3 sm:px-6 py-6 space-y-5">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Riwayat Membaca</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar buku digital yang pernah Anda baca.</p>
        </div>
        <a
            href="{{ route('member.books.index') }}"
            class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-500/20 hover:opacity-95 transition shrink-0"
        >
            Jelajahi Buku
        </a>
    </div>

    {{-- Kontainer Daftar Riwayat --}}
    <section class="{{ $box }}">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-bold text-slate-900">Aktivitas Baca</h2>
            <span class="text-xs text-slate-500 tabular-nums">
                {{ $histories->total() }} riwayat
            </span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($histories as $h)
                <div class="py-4 first:pt-1 last:pb-1 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-blue-50 text-blue-600 ring-1 ring-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $h->book->title ?? '-' }}</p>
                            <div class="mt-0.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                                <span>{{ $h->last_read_at?->format('d M Y, H:i') ?? '-' }}</span>
                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                <span class="inline-block px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-medium capitalize">
                                    {{ $h->source ?? 'web' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if ($h->book_id)
                        <a
                            href="{{ route('member.books.show', $h->book_id) }}"
                            class="shrink-0 h-9 px-4 inline-flex items-center rounded-full bg-blue-50 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition"
                        >
                            Baca lagi
                        </a>
                    @endif
                </div>
            @empty
                <div class="py-12 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada riwayat membaca</p>
                    <p class="mt-1 text-xs text-slate-400">Mulai baca buku digital agar aktivitas Anda tercatat di sini.</p>
                </div>
            @endforelse
        </div>

        @if ($histories->hasPages())
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $histories->links() }}
            </div>
        @endif
    </section>
</div>
@endsection