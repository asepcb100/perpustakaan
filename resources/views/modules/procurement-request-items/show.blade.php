@php
    $price = $item->est_price !== null ? (float) $item->est_price : null;
    $meta = collect([
        ['Permintaan', $item->request?->number ?: '-'],
        ['Judul Permintaan', $item->request?->title ?: '-'],
        ['Buku Katalog', $item->book?->title ?: '-'],
        ['ISBN', $item->isbn ?: '-'],
        ['Penerbit', $item->publisher ?: '-'],
        ['Jumlah Diminta', $item->qty_requested.' eksemplar'],
        ['Estimasi Harga', $price !== null ? 'Rp '.number_format($price, 0, ',', '.') : '-'],
        ['Estimasi Subtotal', $price !== null ? 'Rp '.number_format($price * $item->qty_requested, 0, ',', '.') : '-'],
    ]);
@endphp

<x-app-layout>
    <x-slot name="title">{{ $item->title }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Item Pengadaan</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $item->title }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">
                    {{ $item->qty_requested }} eksemplar
                    &middot; {{ $item->request?->number ?: 'Tanpa permintaan' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('procurement-request-items.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('procurement-request-items.edit', $item) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="max-w-4xl space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Detail Item</h3>
                <p class="mb-3 text-[11px] text-[#606060]">Informasi judul dan estimasi biaya pengadaan.</p>
                <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2">
                    @foreach ($meta as [$label, $value])
                        <div>
                            <div class="text-[11px] text-[#606060]">{{ $label }}</div>
                            <div class="mt-0.5 break-words text-[12px] font-medium text-[#0f0f0f]">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($item->request)
                    <a href="{{ route('procurement-requests.show', $item->request) }}" class="inline-flex items-center gap-2 rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        Lihat permintaan induk
                    </a>
                @endif
                @if ($item->book)
                    <a href="{{ route('books.show', $item->book) }}" class="inline-flex items-center gap-2 rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        Lihat buku katalog
                    </a>
                @endif
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
