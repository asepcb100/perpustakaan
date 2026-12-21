<x-app-layout>
    <x-slot name="title">Item Penghapusan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $rows = $items->map(function ($item) {
                $copy = $item->bookCopy;
                return [
                    'id' => $item->id,
                    'write_off_id' => $item->write_off_id,
                    'document_number' => $item->writeOff?->document_number ?: '-',
                    'proposed_at' => $item->writeOff?->proposed_at?->translatedFormat('d M Y') ?: '-',
                    'proposed_at_value' => $item->writeOff?->proposed_at?->format('Y-m-d') ?: '',
                    'copy_label' => trim(implode(' — ', array_filter([$copy?->inventory_number, $copy?->book?->title]))),
                    'isbn' => $copy?->book?->isbn ?: '-',
                    'condition' => $item->condition ? (\App\Enums\CopyCondition::tryFrom($item->condition)?->label() ?? $item->condition) : '-',
                    'book_value' => $item->book_value !== null ? 'Rp '.number_format((float) $item->book_value, 0, ',', '.') : '-',
                    'book_value_value' => (float) ($item->book_value ?? 0),
                    'reason' => $item->reason ?: '-',
                    'show_url' => route('book-write-off-items.show', $item),
                    'edit_url' => route('book-write-off-items.edit', $item),
                    'delete_url' => route('book-write-off-items.destroy', $item),
                    'search' => mb_strtolower(implode(' ', array_filter([$item->writeOff?->document_number, $copy?->inventory_number, $copy?->book?->title, $copy?->book?->isbn, $item->reason, $item->note]))),
                ];
            })->values()->all();
            $writeOffOptions = $writeOffs->map(fn ($w) => ['value' => $w->id, 'label' => $w->document_number])->values()->all();
        @endphp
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
        <script id="writeoff-items-data" type="application/json">@json($rows)</script>
        <script id="writeoff-item-docs" type="application/json">@json($writeOffOptions)</script>
        <div x-data="{
            rows: JSON.parse(document.getElementById('writeoff-items-data').textContent),
            docs: JSON.parse(document.getElementById('writeoff-item-docs').textContent),
            query: '', docFilter: '', sortKey: 'proposed_at_value', sortDir: 'desc', page: 1, perPage: 10,
            deleteOpen: false, deleteName: '', deleteAction: '',
            init() { const self=this; const $el=window.jQuery(this.$refs.docFilter); $el.select2({width:'100%', placeholder:'Semua dokumen', allowClear:true}); $el.on('change', function(){ self.docFilter=this.value; self.page=1; }); },
            get filtered() { const q=this.query.trim().toLowerCase(); let data=this.rows; if(q) data=data.filter(r=>r.search.includes(q)); if(this.docFilter) data=data.filter(r=>r.write_off_id===this.docFilter); const dir=this.sortDir==='asc'?1:-1; return [...data].sort((a,b)=>String(a[this.sortKey]).localeCompare(String(b[this.sortKey]),'id',{numeric:true})*dir); },
            get totalFiltered(){ return this.filtered.length; }, get totalPages(){ return Math.max(1, Math.ceil(this.totalFiltered/this.perPage)); },
            get paged(){ const s=(this.page-1)*this.perPage; return this.filtered.slice(s,s+this.perPage); },
            get rangeStart(){ return this.totalFiltered===0?0:(this.page-1)*this.perPage+1; }, get rangeEnd(){ return Math.min(this.page*this.perPage,this.totalFiltered); },
            sort(key){ if(this.sortKey===key) this.sortDir=this.sortDir==='asc'?'desc':'asc'; else {this.sortKey=key; this.sortDir='asc';} this.page=1; },
            sortMark(key){ return this.sortKey===key ? (this.sortDir==='asc'?'↑':'↓') : ''; }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Pengadaan &amp; Aset BOS</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Item Penghapusan</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Rincian eksemplar pada dokumen penghapusan buku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Dashboard</a>
                    <a href="{{ route('book-write-off-items.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Tambah Item</a>
                </div>
            </div>
            <div class="w-full space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Pencarian realtime</label>
                        <input type="text" x-model="query" @input="page=1" placeholder="Ketik nomor dokumen, inventaris, judul, atau alasan..." class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="w-full sm:w-64">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Dokumen</label>
                        <select x-ref="docFilter" class="w-full"><option value=""></option>@foreach ($writeOffOptions as $opt)<option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Baris</label>
                        <select x-model.number="perPage" @change="page=1" class="rounded-lg border border-[#d8d8d8] bg-white px-2 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]"><option value="5">5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select>
                    </div>
                </div>
                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div><h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Item Penghapusan</h3><p class="text-[12px] text-[#606060]">Kelola item penghapusan koleksi.</p></div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]"><tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Dokumen</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Kondisi</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Nilai</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Alasan</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                            </tr></thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5"><div class="font-mono text-[11px] text-[#0f0f0f]" x-text="row.document_number"></div><div class="text-[10px] text-[#909090]" x-text="row.proposed_at"></div></td>
                                        <td class="max-w-[280px] px-4 py-2.5"><div class="truncate font-medium text-[#0f0f0f]" :title="row.copy_label" x-text="row.copy_label"></div><div class="text-[11px] text-[#606060] font-mono" x-text="row.isbn"></div></td>
                                        <td class="px-4 py-2.5 text-[#606060]" x-text="row.condition"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.book_value"></td>
                                        <td class="px-4 py-2.5 text-[#606060]" x-text="row.reason"></td>
                                        <td class="px-4 py-2.5"><div class="flex items-center justify-end gap-1.5">
                                            <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Lihat</a>
                                            <a :href="row.edit_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                            <button type="button" @click="deleteOpen=true; deleteName=row.copy_label; deleteAction=row.delete_url" class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                        </div></td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered===0"><td colspan="6" class="px-5 py-14 text-center"><div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada item penghapusan</div><div class="mt-1 text-[12px] text-[#606060]">Tambahkan item dari dokumen penghapusan.</div></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>-<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> item</p>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="page>1&&page--" :disabled="page===1" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                            <template x-for="n in totalPages" :key="n"><button type="button" @click="page=n" :class="page===n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'" class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium" x-text="n"></button></template>
                            <button type="button" @click="page<totalPages&&page++" :disabled="page===totalPages" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>
            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="deleteOpen=false"></div>
                <div x-show="deleteOpen" x-transition class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus item?</h3>
                    <p class="mt-1 text-[12px] text-[#606060]">Item <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus permanen.</p>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen=false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="deleteAction" method="POST">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button></form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
