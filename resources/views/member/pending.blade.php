@extends('layouts.member')

@section('content')
@php
    $school = \App\Models\SchoolProfile::query()->first();
    $schoolName = $school?->name ?: 'Perpustakaan Digital';
    $initial = mb_strtoupper(mb_substr($member->name ?: 'A', 0, 1));
    $memberPhoto = ! empty($member->photo_path)
        ? asset('storage/' . ltrim($member->photo_path, '/'))
        : ($member->avatar_url ?: null);
@endphp

<div class="px-3 sm:px-6 py-3 sm:py-8 lg:py-12 min-h-[calc(100vh-8rem)] flex items-start lg:items-center justify-center">
    <div class="mx-auto w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-7 items-stretch">

        {{-- CARD 1: Kartu Anggota Perpustakaan Premium (Tampil PERTAMA di mobile, di kanan pada desktop) --}}
        <section class="order-1 lg:order-2 lg:col-span-6 flex flex-col justify-center">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-zinc-900 to-stone-900 p-5 sm:p-8 text-white shadow-2xl shadow-slate-900/25 ring-1 ring-amber-400/25 sm:aspect-[1.58/1] flex flex-col justify-between gap-4">
                {{-- Efek Cahaya Emas & Pola Geometris --}}
                <div class="pointer-events-none absolute -right-16 -top-16 w-64 h-64 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-16 -bottom-16 w-56 h-56 rounded-full bg-orange-500/15 blur-3xl"></div>
                <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(circle at 2px 2px, #fbbf24 1px, transparent 0); background-size: 20px 20px;"></div>

                {{-- Bagian Atas Kartu --}}
                <div class="relative flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-amber-300/90">
                            Kartu Anggota
                        </p>
                        <h2 class="mt-0.5 text-sm sm:text-base font-bold tracking-tight text-white truncate">
                            {{ $schoolName }}
                        </h2>
                    </div>

                    <span class="shrink-0 inline-flex items-center gap-1 rounded-full bg-amber-400/15 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300 ring-1 ring-amber-300/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        Pending
                    </span>
                </div>

                {{-- Bagian Tengah Kartu: Avatar + Identitas --}}
                <div class="relative flex items-center gap-3.5 sm:gap-4" x-data="{ imgFailed: false }">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 shrink-0 rounded-2xl bg-gradient-to-br from-amber-300 via-amber-400 to-orange-500 p-[2px] shadow-lg shadow-amber-500/20">
                        <div class="w-full h-full rounded-[14px] bg-slate-900 overflow-hidden flex items-center justify-center text-amber-300 text-lg sm:text-xl font-extrabold">
                            @if ($memberPhoto)
                                <img
                                    src="{{ $memberPhoto }}"
                                    alt="{{ $member->name }}"
                                    x-show="!imgFailed"
                                    x-on:error="imgFailed = true"
                                    class="w-full h-full object-cover"
                                >
                                <span x-show="imgFailed" x-cloak>{{ $initial }}</span>
                            @else
                                {{ $initial }}
                            @endif
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-base sm:text-xl font-extrabold tracking-tight text-white truncate">
                            {{ $member->name }}
                        </p>
                        <p class="text-xs text-slate-300 truncate mt-0.5">
                            {{ $member->email }}
                        </p>
                    </div>
                </div>

                {{-- Bagian Bawah Kartu: Nomor Anggota & Chip Emas --}}
                <div class="relative flex items-end justify-between gap-4 pt-3 border-t border-white/10">
                    <div>
                        <p class="text-[9px] font-medium uppercase tracking-[0.2em] text-slate-400">
                            Nomor Anggota
                        </p>
                        <p class="mt-0.5 font-mono text-sm sm:text-base font-bold tracking-widest text-amber-200">
                            {{ $member->member_no }}
                        </p>
                    </div>

                    <svg class="w-9 h-7 sm:w-10 sm:h-8 shrink-0 text-amber-300/80" viewBox="0 0 40 30" fill="none" aria-hidden="true">
                        <rect x="1" y="1" width="38" height="28" rx="6" fill="url(#goldChip)" fill-opacity="0.25" stroke="currentColor" stroke-width="1.2"/>
                        <path d="M1 11h38M1 19h38M14 1v28M26 1v28" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.6"/>
                        <defs>
                            <linearGradient id="goldChip" x1="0" y1="0" x2="40" y2="30" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FDE68A"/>
                                <stop offset="1" stop-color="#D97706"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>

            <p class="mt-2.5 text-center text-[11px] text-slate-400">
                Pratinjau kartu anggota digital Anda. Status berubah menjadi <strong class="text-emerald-600">Aktif</strong> setelah disetujui petugas.
            </p>
        </section>

        {{-- CARD 2: Status & Animasi Menunggu Persetujuan (Tampil DI BAWAH di mobile, di kiri pada desktop) --}}
        <section class="order-2 lg:order-1 lg:col-span-6 rounded-3xl bg-white p-4 sm:p-8 shadow-xl shadow-slate-900/5 ring-1 ring-slate-200/70 flex flex-col justify-between gap-4 sm:gap-6">
            <div class="space-y-3.5 sm:space-y-5">
                {{-- Animasi SVG Verifikasi --}}
                <div class="flex flex-row items-center gap-3.5 sm:gap-4 text-left">
                    <div class="relative w-12 h-12 sm:w-16 sm:h-16 shrink-0 flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full bg-amber-400/25 animate-ping" style="animation-duration: 2.6s;"></span>
                        <span class="absolute inset-1 rounded-full bg-amber-50 ring-1 ring-amber-200"></span>
                        <svg class="absolute inset-0 w-full h-full animate-spin text-amber-500/70" style="animation-duration: 12s;" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                            <circle cx="32" cy="32" r="29" stroke="currentColor" stroke-width="1.5" stroke-dasharray="5 7" stroke-linecap="round"/>
                        </svg>
                        <svg class="relative w-5 h-5 sm:w-7 sm:h-7 text-amber-600 animate-pulse" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3.5 2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] sm:text-[11px] font-semibold text-amber-700 ring-1 ring-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            Menunggu Verifikasi
                        </span>
                        <h1 class="mt-1 text-lg sm:text-2xl font-extrabold tracking-tight text-slate-900 leading-tight">
                            Menunggu Persetujuan
                        </h1>
                    </div>
                </div>

                <p class="text-xs sm:text-sm leading-relaxed text-slate-600">
                    Pendaftaran Anda telah kami terima. Petugas perpustakaan sedang meninjau data akun Anda sebelum kartu anggota diaktifkan.
                </p>

                @if (session('status'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-3 text-xs font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Stepper Ringkas --}}
                <div class="grid grid-cols-3 gap-2 rounded-2xl bg-slate-50 p-2.5 sm:p-3.5 ring-1 ring-slate-200/70">
                    <div class="flex flex-col items-center text-center gap-1">
                        <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-semibold text-slate-800">Daftar</span>
                    </div>
                    <div class="flex flex-col items-center text-center gap-1">
                        <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center shadow-sm ring-4 ring-amber-100 animate-pulse">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 1.5"/>
                            </svg>
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-bold text-amber-700">Verifikasi</span>
                    </div>
                    <div class="flex flex-col items-center text-center gap-1 opacity-55">
                        <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75"/>
                            </svg>
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-medium text-slate-500">Aktif</span>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-1">
                <a
                    href="{{ route('member.pending') }}"
                    class="w-full inline-flex h-11 items-center justify-center gap-2 rounded-full bg-slate-900 px-5 text-xs font-semibold text-white shadow-md shadow-slate-900/15 hover:bg-slate-800 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                    Muat Ulang Status
                </a>
            </div>
        </section>

    </div>
</div>
@endsection