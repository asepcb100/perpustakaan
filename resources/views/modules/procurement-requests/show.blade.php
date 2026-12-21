@php
    $statusStyles = [
        'draft' => 'bg-[#f2f2f2] text-[#606060]',
        'diajukan' => 'bg-[#E8EEFB] text-[#2f5fb3]',
        'disetujui' => 'bg-[#E7F5F0] text-[#23866F]',
        'ditolak' => 'bg-[#fdf2f1] text-[#c0392b]',
        'dibatalkan' => 'bg-gray-100 text-gray-600',
        'ditutup' => 'bg-[#FEF3D6] text-[#8a5a10]',
    ];

    $items = $procurementRequest->items;
    $totalEstimate = $items->sum(fn ($item) => (float) ($item->est_price ?? 0) * $item->qty_requested);
    $hasEstimate = $items->contains(fn ($item) => $item->est_price !== null);

    $meta = collect([
        ['Nomor', $procurementRequest->number],
        ['Pemohon', $procurementRequest->requester?->name ?: '-'],
        ['Target Pengguna', $procurementRequest->target_group ?: '-'],
        ['Dibutuhkan Pada', $procurementRequest->needed_by?->translatedFormat('d M Y') ?: '-'],
        ['Disetujui Oleh', $procurementRequest->approver?->name ?: '-'],
        ['Disetujui Pada', $procurementRequest->approved_at?->translatedFormat('d M Y H.i') ?: '-'],
        ['Alasan Penutupan', $procurementRequest->closed_reason ?: '-'],
        ['Dibuat', $procurementRequest->created_at?->translatedFormat('d M Y H.i') ?: '-'],
    ]);
@endphp

<x-app-layout>
    <x-slot name="title">{{ $procurementRequest->title }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Permintaan Pengadaan</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $procurementRequest->title }}</h1>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-[12px] text-[#606060]">
                    <span class="font-mono">{{ $procurementRequest->number }}</span>
                    <span>&middot;</span>
                    <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $statusStyles[$procurementRequest->status->value] ?? 'bg-[#f2f2f2] text-[#606060]' }}">{{ $procurementRequest->status->label() }}</span>
                    <span>&middot;</span>
                    <span>{{ $items->count() }} judul</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('procurement-requests.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('procurement-requests.print', $procurementRequest) }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                    Cetak
                </a>
                <a href="{{ route('procurement-requests.edit', $procurementRequest) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="max-w-5xl space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Ringkasan Permintaan</h3>
                <p class="mb-3 text-[11px] text-[#606060]">Informasi pengusul dan status persetujuan.</p>
                <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2">
                    @foreach ($meta as [$label, $value])
                        <div>
                            <div class="text-[11px] text-[#606060]">{{ $label }}</div>
                            <div class="mt-0.5 break-words text-[12px] font-medium text-[#0f0f0f]">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($procurementRequest->note)
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Catatan</h3>
                    <p class="mb-2 text-[11px] text-[#606060]">Pesan tambahan dari pemohon.</p>
                    <p class="whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $procurementRequest->note }}</p>
                </div>
            @endif

            <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Item Diminta</h3>
                        <p class="text-[12px] text-[#606060]">Rincian judul yang diusulkan dalam permintaan ini.</p>
                    </div>
                    <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $items->count() }} judul</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Judul</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Qty</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Est. Harga</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse ($items as $item)
                                <tr class="align-top hover:bg-[#fafafa]">
                                    <td class="max-w-[360px] px-4 py-2.5">
                                        <div class="truncate font-medium text-[#0f0f0f]" title="{{ $item->title }}">{{ $item->title }}</div>
                                        <div class="truncate text-[11px] text-[#606060]">
                                            {{ $item->isbn ?: 'Tanpa ISBN' }}
                                            @if ($item->publisher)
                                                &middot; {{ $item->publisher }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $item->qty_requested }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                        {{ $item->est_price !== null ? 'Rp '.number_format((float) $item->est_price, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-medium text-[#0f0f0f]">
                                        {{ $item->est_price !== null ? 'Rp '.number_format((float) $item->est_price * $item->qty_requested, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada item</div>
                                        <div class="mt-1 text-[12px] text-[#606060]">Item pengadaan untuk permintaan ini belum ditambahkan.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($items->isNotEmpty() && $hasEstimate)
                            <tfoot class="border-t border-[#e5e5e5] bg-[#fafafa]">
                                <tr>
                                    <td colspan="3" class="px-4 py-2.5 text-right text-[11px] font-medium text-[#606060]">Total estimasi</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right text-[12px] font-semibold text-[#0f0f0f]">Rp {{ number_format($totalEstimate, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div
    </x-app-shell>
</x-app-layout>
