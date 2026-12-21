@php
    $sourceStyles = [
        'pembelian' => 'bg-[#E8EEFB] text-[#2f5fb3]',
        'hibah' => 'bg-[#E7F5F0] text-[#23866F]',
        'donasi' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'transfer' => 'bg-[#f2f2f2] text-[#606060]',
        'tukar' => 'bg-[#f2f2f2] text-[#606060]',
        'lainnya' => 'bg-[#f2f2f2] text-[#606060]',
    ];

    $rows = $receipts->map(function ($receipt) use ($sourceStyles) {
        return [
            'id' => $receipt->id,
            'number' => $receipt->receipt_number,
            'supplier' => $receipt->supplier ?: ($receipt->donor_name ?: '-'),
            'invoice' => $receipt->invoice_no ?: '',
            'received_at' => $receipt->received_at?->translatedFormat('d M Y') ?: '-',
            'received_at_value' => $receipt->received_at?->format('Y-m-d') ?: '',
            'source' => ucfirst($receipt->source),
            'source_value' => $receipt->source,
            'source_class' => $sourceStyles[$receipt->source] ?? 'bg-[#f2f2f2] text-[#606060]',
            'funding' => $receipt->fundingSource?->name ?: '-',
            'receiver' => $receipt->receiver?->name ?: '-',
            'items_count' => (int) $receipt->items_count,
            'qty_good' => (int) ($receipt->items_sum_qty_good ?? 0),
            'qty_damaged' => (int) ($receipt->items_sum_qty_damaged ?? 0),
            'show_url' => route('book-receipts.show', $receipt),
            'edit_url' => route('book-receipts.edit', $receipt),
            'delete_url' => route('book-receipts.destroy', $receipt),
            'search' => mb_strtolower(implode(' ', array_filter([
                $receipt->receipt_number,
                $receipt->supplier,
                $receipt->donor_name,
                $receipt->invoice_no,
                $receipt->source,
                $receipt->fundingSource?->name,
                $receipt->receiver?->name,
                $receipt->note,
            ]))),
        ];
    })->values()->all();

    $sourceOptions = collect($sources)->map(fn ($source) => [
        'value' => $source,
        'label' => ucfirst($source),
    ])->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Penerimaan Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="book-receipts-data" type="application/json">@json($rows)</script>
        <script id="book-receipt-sources" type="application/json">@json($sourceOptions)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('book-receipts-data').textContent),
            sources: JSON.parse(document.getElementById('book-receipt-sources').textContent),
            query: '',
            sourceFilter: '',
            sortKey: 'received_at_value',
            sortDir: 'desc',
            page: 1,
            perPage: 10,
            deleteOpen: false,
            deleteName: '',
            deleteAction: '',
            get filtered() {
                const q = this.query.trim().toLowerCase();
                let data = this.rows;
                if (q) {
                    data = data.filter((row) => row.search.includes(q));
                }
                if (this.sourceFilter) {
                    data = data.filter((row) => row.source_value === this.sourceFilter);
                }
                const dir = this.sortDir === 'asc' ? 1 : -1;
                const key = this.sortKey;
                return [...data].sort((a, b) => String(a[key]).localeCompare(String(b[key]), 'id', { numeric: true }) * dir);
            },
            get totalFiltered() {
                return this.filtered.length;
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.totalFiltered / this.perPage));
            },
            get paged() {
                const start = (this.page - 1) * this.perPage;
                return this.filtered.slice(start, start + this.perPage);
            },
            get rangeStart() {
                return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1;
            },
            get rangeEnd() {
                return Math.min(this.page * this.perPage, this.totalFiltered);
            },
            sort(key) {
                if (this.sortKey === key) {
                    this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortKey = key;
                    this.sortDir = 'asc';
                }
                this.page = 1;
            },
            sortMark(key) {
                return this.sortKey === key ? (this.sortDir === 'asc' ? '▲' : '▼') : '';
            },
            onSearch() {
                this.page = 1;
            }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Pengadaan &amp; Aset BOS</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Penerimaan Buku</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model BookReceipt &bull; {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('book-receipts.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                        Tambah Penerimaan
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="receipt-search">Pencarian realtime</label>
                        <input id="receipt-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nomor, supplier, invoice, donatur..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="receipt-source">Sumber</label>
                            <select id="receipt-source" x-model="sourceFilter" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="">Semua</option>
                                <template x-for="source in sources" :key="source.value">
                                    <option :value="source.value" x-text="source.label"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="receipt-per-page">Baris</label>
                            <select id="receipt-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <button type="button" x-show="query !== '' || sourceFilter !== ''" x-cloak @click="query = ''; sourceFilter = ''; onSearch()" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</button>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Penerimaan Buku</h3>
                            <p class="text-[12px] text-[#606060]">Buku masuk dari pembelian, hibah, atau donasi.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('number')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Penerimaan <span class="text-[9px] text-[#909090]" x-text="sortMark('number')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('received_at_value')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Tanggal <span class="text-[9px] text-[#909090]" x-text="sortMark('received_at_value')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('source')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Sumber <span class="text-[9px] text-[#909090]" x-text="sortMark('source')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('funding')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Sumber Dana <span class="text-[9px] text-[#909090]" x-text="sortMark('funding')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('items_count')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Item <span class="text-[9px] text-[#909090]" x-text="sortMark('items_count')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="max-w-[300px] px-4 py-2.5">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded bg-[#C9402F]/10 text-[#C9402F]">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                </span>
                                                <div class="min-w-0">
                                                    <div class="truncate font-mono font-medium text-[#0f0f0f]" x-text="row.number"></div>
                                                    <div class="truncate text-[11px] text-[#606060]">
                                                        <span x-text="row.supplier"></span>
                                                        <template x-if="row.invoice"><span> &middot; <span x-text="row.invoice"></span></span></template>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.received_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold" :class="row.source_class" x-text="row.source"></span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]" x-text="row.funding"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                            <span x-text="row.items_count"></span> judul
                                            <div class="text-[10px]"><span class="text-[#23866F]" x-text="row.qty_good + ' baik'"></span> &middot; <span class="text-[#c0392b]" x-text="row.qty_damaged + ' rusak'"></span></div>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a :href="row.show_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]" title="Lihat">Lihat</a>
                                                <a :href="row.edit_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]" title="Edit">Edit</a>
                                                <button type="button" @click="deleteOpen = true; deleteName = row.number; deleteAction = row.delete_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]" title="Hapus">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' || sourceFilter !== '' ? 'Tidak ada hasil' : 'Belum ada penerimaan'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' || sourceFilter !== '' ? 'Coba ubah kata kunci atau filter.' : 'Tambahkan penerimaan untuk mencatat buku masuk.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> penerimaan
                        </p>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="page > 1 && page--" :disabled="page === 1" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                            <template x-for="n in totalPages" :key="n">
                                <button type="button" @click="page = n" :class="page === n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'" class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium" x-text="n"></button>
                            </template>
                            <button type="button" @click="page < totalPages && page++" :disabled="page === totalPages" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="deleteOpen = false"></div>
                <div x-show="deleteOpen" x-transition @keydown.escape.window="deleteOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus penerimaan?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Penerimaan <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus permanen. Penerimaan yang masih memiliki item tidak dapat dihapus.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
