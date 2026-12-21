<x-app-layout>
    <x-slot name="title">Penerimaan {{ $receipt->receipt_number }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $sourceStyles = [
                'pembelian' => 'bg-[#E8EEFB] text-[#2f5fb3]',
                'hibah' => 'bg-[#E7F5F0] text-[#23866F]',
                'donasi' => 'bg-[#FEF3D6] text-[#8a5a10]',
                'transfer' => 'bg-[#f2f2f2] text-[#606060]',
                'tukar' => 'bg-[#f2f2f2] text-[#606060]',
                'lainnya' => 'bg-[#f2f2f2] text-[#606060]',
            ];

            $items = $receipt->items;
            $totalGood = $items->sum('qty_good');
            $totalDamaged = $items->sum('qty_damaged');
            $totalValue = $items->sum(fn ($item) => (float) ($item->unit_price ?? 0) * ($item->qty_good + $item->qty_damaged));
            $hasValue = $items->contains(fn ($item) => $item->unit_price !== null);

            $meta = collect([
                ['Nomor Penerimaan', $receipt->receipt_number],
                ['Tanggal Terima', $receipt->received_at?->translatedFormat('d M Y') ?: '-'],
                ['Sumber Perolehan', ucfirst($receipt->source)],
                ['Pemasok', $receipt->supplier ?: '-'],
                ['Nomor Invoice', $receipt->invoice_no ?: '-'],
                ['Tanggal Pembelian', $receipt->purchased_at?->translatedFormat('d M Y') ?: '-'],
                ['Sumber Dana', $receipt->fundingSource?->name ?: '-'],
                ['Donatur', $receipt->donor_name ?: '-'],
                ['Penerima', $receipt->receiver?->name ?: '-'],
                ['Dibuat', $receipt->created_at?->translatedFormat('d M Y H.i') ?: '-'],
            ]);
        @endphp

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Penerimaan Buku</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $receipt->receipt_number }}</h1>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-[12px] text-[#606060]">
                    <span>{{ $receipt->received_at?->translatedFormat('d M Y') ?: '-' }}</span>
                    <span>&middot;</span>
                    <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $sourceStyles[$receipt->source] ?? 'bg-[#f2f2f2] text-[#606060]' }}">{{ ucfirst($receipt->source) }}</span>
                    <span>&middot;</span>
                    <span>{{ $items->count() }} judul</span>
                    <span>&middot;</span>
                    <span>{{ $totalGood }} baik / {{ $totalDamaged }} rusak</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('book-receipts.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('book-receipt-items.create', ['receipt' => $receipt->id]) }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                    Tambah Item
                </a>
                <a href="{{ route('book-receipts.edit', $receipt) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="max-w-5xl space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Ringkasan Penerimaan</h3>
                <p class="mb-3 text-[11px] text-[#606060]">Asal perolehan dan pihak yang menerima.</p>
                <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2">
                    @foreach ($meta as [$label, $value])
                        <div>
                            <div class="text-[11px] text-[#606060]">{{ $label }}</div>
                            <div class="mt-0.5 break-words text-[12px] font-medium text-[#0f0f0f]">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($receipt->note)
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Catatan</h3>
                    <p class="mb-2 text-[11px] text-[#606060]">Pesan tambahan pada dokumen penerimaan.</p>
                    <p class="whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $receipt->note }}</p>
                </div>
            @endif

            <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Item Diterima</h3>
                        <p class="text-[12px] text-[#606060]">Rincian buku beserta kondisi dan harga satuan.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $items->count() }} judul</span>
                        <a href="{{ route('book-receipt-items.create', ['receipt' => $receipt->id]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Tambah</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Buku</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Referensi Permintaan</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Baik</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Rusak</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Harga Satuan</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Nilai</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse ($items as $item)
                                <tr class="align-top hover:bg-[#fafafa]">
                                    <td class="max-w-[280px] px-4 py-2.5">
                                        <div class="truncate font-medium text-[#0f0f0f]" title="{{ $item->book?->title }}">{{ $item->book?->title ?: '-' }}</div>
                                        <div class="truncate text-[11px] text-[#606060]">
                                            <span class="font-mono">{{ $item->book?->isbn ?: 'Tanpa ISBN' }}</span>
                                            @if ($item->shelf)
                                                &middot; Rak {{ $item->shelf->code }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                        @if ($item->requestItem)
                                            <a href="{{ route('procurement-request-items.show', $item->requestItem) }}" class="font-mono text-[11px] text-[#2f5fb3] hover:underline">{{ $item->requestItem->request?->number ?: 'Lihat item' }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-medium text-[#23866F]">{{ $item->qty_good }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-medium text-[#c0392b]">{{ $item->qty_damaged }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                        {{ $item->unit_price !== null ? 'Rp '.number_format((float) $item->unit_price, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-medium text-[#0f0f0f]">
                                        {{ $item->unit_price !== null ? 'Rp '.number_format((float) $item->unit_price * ($item->qty_good + $item->qty_damaged), 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('book-receipt-items.edit', $item) }}" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                            <form method="POST" action="{{ route('book-receipt-items.destroy', $item) }}" onsubmit="return confirm('Hapus item penerimaan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada item</div>
                                        <div class="mt-1 text-[12px] text-[#606060]">Item penerimaan untuk dokumen ini belum ditambahkan.</div>
                                        <a href="{{ route('book-receipt-items.create', ['receipt' => $receipt->id]) }}" class="mt-3 inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white hover:bg-[#b73728]">Tambah Item</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($items->isNotEmpty() && $hasValue)
                            <tfoot class="border-t border-[#e5e5e5] bg-[#fafafa]">
                                <tr>
                                    <td colspan="6" class="px-4 py-2.5 text-right text-[11px] font-medium text-[#606060]">Total nilai</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right text-[12px] font-semibold text-[#0f0f0f]">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
