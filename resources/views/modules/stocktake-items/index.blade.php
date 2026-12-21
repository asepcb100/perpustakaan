@php
    $rows = $items->map(function ($item) {
        $copy = $item->bookCopy;
        $expectedLocation = $item->expected_location ? (\App\Enums\CopyLocation::tryFrom($item->expected_location)?->label() ?? $item->expected_location) : '-';
        $foundLocation = $item->found_location ? (\App\Enums\CopyLocation::tryFrom($item->found_location)?->label() ?? $item->found_location) : '-';
        $expectedCondition = $item->expected_condition ? (\App\Enums\CopyCondition::tryFrom($item->expected_condition)?->label() ?? $item->expected_condition) : '-';
        $foundCondition = $item->found_condition ? (\App\Enums\CopyCondition::tryFrom($item->found_condition)?->label() ?? $item->found_condition) : '-';
        $checked = $item->found_location !== null || $item->found_condition !== null;
        return [
            'id' => $item->id,
            'stocktake_id' => $item->stocktake_id,
            'stocktake_code' => $item->stocktake?->code ?: '-',
            'stocktake_title' => $item->stocktake?->title ?: '-',
            'copy_label' => trim(implode(' — ', array_filter([$copy?->inventory_number, $copy?->book?->title]))),
            'isbn' => $copy?->book?->isbn ?: '-',
            'shelf' => $copy?->shelf?->code ?: '-',
            'expected' => $expectedLocation.', '.$expectedCondition,
            'found' => $foundLocation.', '.$foundCondition,
            'status' => $item->is_matched ? 'Sesuai' : ($checked ? 'Selisih' : 'Belum dicek'),
            'status_class' => $item->is_matched ? 'bg-[#E7F5F0] text-[#23866F]' : ($checked ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#f2f2f2] text-[#606060]'),
            'show_url' => route('stocktake-items.show', $item),
            'edit_url' => route('stocktake-items.edit', $item),
            'delete_url' => route('stocktake-items.destroy', $item),
            'search' => mb_strtolower(implode(' ', array_filter([
                $item->stocktake?->code, $item->stocktake?->title, $copy?->inventory_number, $copy?->book?->title, $copy?->book?->isbn, $copy?->barcode, $item->note,
            ]))),
        ];
    })->values()->all();
    $stocktakeOptions = $stocktakes->map(fn ($s) => ['value' => $s->id, 'label' => $s->code.' — '.$s->title])->values()->all();
@endphp
<x-app-layout>
    <x-slot name="title">Item Stok Opname</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
            .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
            .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
            .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
            .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
        </style>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script id="stocktake-items-data" type="application/json">@json($rows)</script>
        <script id="stocktake-item-stocktakes" type="application/json">@json($stocktakeOptions)</script>
        <div x-data="{
            rows: JSON.parse(document.getElementById('stocktake-items-data').textContent),
            stocktakes: JSON.parse(document.getElementById('stocktake-item-stocktakes').textContent),
            query: '', stocktakeFilter: '', sortKey: 'stocktake_code', sortDir: 'desc', page: 1, perPage: 10,
            deleteOpen: false, deleteName: '', deleteAction: '',
            init() {
                const self = this;
                const $el = window.jQuery(this.$refs.stocktakeFilter);
                $el.select2({ width: '100%', placeholder: 'Semua sesi', allowClear: true });
                $el.on('change', function() { self.stocktakeFilter = this.value; self.page = 1; });
            },
            get filtered() {
                const q = this.query.trim().toLowerCase();
                let data = this.rows;
                if (q) data = data.filter((row) => row.search.includes(q));
                if (this.stocktakeFilter) data = data.filter((row) => row.stocktake_id === this.stocktakeFilter);
                const dir = this.sortDir === 'asc' ? 1 : -1;
                const key = this.sortKey;
                return [...data].sort((a, b) => String(a[key]).localeCompare(String(b[key]), 'id', { numeric: true }) * dir);
            },
            get totalFiltered() { return this.filtered.length; },
            get totalPages() { return Math.max(1, Math.ceil(this.totalFiltered / this.perPage)); },
            get paged() { const start = (this.page - 1) * this.perPage; return this.filtered.slice(start, start + this.perPage); },
            get rangeStart() { return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1; },
            get rangeEnd() { return Math.min(this.page * this.perPage, this.totalFiltered); },
            sort(key) { if (this.sortKey === key) this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc'; else { this.sortKey = key; this.sortDir = 'asc'; } this.page = 1; },
            sortMark(key) { return this.sortKey === key ? (this.sortDir === 'asc' ? '↑' : '↓') : ''; },
            onSearch() { this.page = 1; }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Pengadaan &amp; Aset BOS</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Item Stok Opname</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Rincian pemeriksaan eksemplar per sesi stok opname.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Dashboard</a>
                    <a href="{{ route('stocktake-items.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Tambah Item</a>
                </div>
            </div>

            <div class="w-full space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="stocktake-item-search">Pencarian realtime</label>
                        <input id="stocktake-item-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik kode sesi, judul buku, inventaris, atau ISBN..." class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="w-full sm:w-72">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="stocktake-filter">Sesi</label>
                        <select id="stocktake-filter" x-ref="stocktakeFilter" class="w-full">
                            <option value=""></option>
                            @foreach ($stocktakeOptions as $opt)
                                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="per-page">Baris</label>
                        <select id="per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white px-2 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <option value="5">5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Item Stok Opname</h3>
                            <p class="text-[12px] text-[#606060]">Kelola hasil pemeriksaan eksemplar.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="px-4 py-2.5 text-[11px] font-medium"><button type="button" @click="sort('stocktake_code')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Sesi <span class="text-[9px] text-[#909090]" x-text="sortMark('stocktake_code')"></span></button></th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium"><button type="button" @click="sort('copy_label')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Eksemplar <span class="text-[9px] text-[#909090]" x-text="sortMark('copy_label')"></span></button></th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Ekspektasi</th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Ditemukan</th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Hasil</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5">
                                            <div class="font-mono text-[11px] text-[#0f0f0f]" x-text="row.stocktake_code"></div>
                                            <div class="max-w-[180px] truncate text-[10px] text-[#909090]" :title="row.stocktake_title" x-text="row.stocktake_title"></div>
                                        </td>
                                        <td class="max-w-[280px] px-4 py-2.5">
                                            <div class="truncate font-medium text-[#0f0f0f]" :title="row.copy_label" x-text="row.copy_label"></div>
                                            <div class="truncate text-[11px] text-[#606060]"><span class="font-mono" x-text="row.isbn"></span> · Rak <span x-text="row.shelf"></span></div>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#606060]" x-text="row.expected"></td>
                                        <td class="px-4 py-2.5 text-[#606060]" x-text="row.found"></td>
                                        <td class="px-4 py-2.5"><span class="inline-flex rounded-md px-2 py-0.5 text-[10px] font-medium" :class="row.status_class" x-text="row.status"></span></td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Lihat</a>
                                                <a :href="row.edit_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                                <button type="button" @click="deleteOpen = true; deleteName = row.copy_label; deleteAction = row.delete_url" class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0"><td colspan="6" class="px-5 py-14 text-center"><div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada item stok opname</div><div class="mt-1 text-[12px] text-[#606060]">Tambahkan item dari sesi stok opname.</div></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>-<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> item</p>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="page > 1 && page--" :disabled="page === 1" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                            <template x-for="n in totalPages" :key="n"><button type="button" @click="page = n" :class="page === n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'" class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium" x-text="n"></button></template>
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
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus item?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Item <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus permanen.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="deleteAction" method="POST">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button></form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
