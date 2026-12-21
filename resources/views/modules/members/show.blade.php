@php
    $photoUrl = $member->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($member->photo_path) : ($member->avatar_url ?: null);
    $initials = collect(explode(' ', trim($member->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $expiresLabel = $member->membership_expires_at?->translatedFormat('d M Y') ?? 'Tidak ditentukan';
    $expired = $member->membership_expires_at && $member->membership_expires_at->isPast();
@endphp

<x-app-layout>
    <x-slot name="title">{{ $member->name }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mx-auto max-w-7xl space-y-6 pb-8">
            {{-- Top Header --}}
            <div class="flex flex-col gap-4 rounded-2xl border border-[#e6e6e6] bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#1C1917] text-[15px] font-bold text-white shadow-inner">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $member->name }}" class="h-full w-full rounded-2xl object-cover">
                        @else
                            {{ $initials ?: 'AG' }}
                        @endif
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-medium uppercase tracking-wider text-[#78716C]">Profil Anggota</span>
                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $member->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-stone-100 text-stone-600 ring-1 ring-stone-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h1 class="mt-0.5 text-[20px] font-bold leading-tight text-[#1C1917]">{{ $member->name }}</h1>
                        <p class="mt-0.5 font-mono text-[12px] text-[#78716C]">
                            {{ $member->member_no }} - <span class="font-sans">{{ $member->kind?->label() ?? 'Anggota' }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('members.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5e5e5] bg-white px-3.5 py-2 text-[12px] font-medium text-[#1C1917] transition hover:bg-[#f7f7f7]">
                        <svg class="h-4 w-4 text-[#78716C]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali
                    </a>
                    <a href="{{ route('members.history', $member) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5e5e5] bg-white px-3.5 py-2 text-[12px] font-medium text-[#1C1917] transition hover:bg-[#f7f7f7]">
                        <svg class="h-4 w-4 text-[#78716C]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Riwayat
                    </a>
                    <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#b53626]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Data
                    </a>
                </div>
            </div>

            @if ($expired)
                <div class="flex items-center gap-2.5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-[12px] font-medium text-amber-800">
                    <svg class="h-4 w-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    Masa berlaku keanggotaan telah berakhir pada {{ $expiresLabel }}. Silakan perbarui masa berlaku anggota.
                </div>
            @endif

            @include('components.member-profile-detail', ['member' => $member, 'portal' => 'admin'])
        </div>
    </x-app-shell>
</x-app-layout>
