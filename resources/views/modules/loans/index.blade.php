<x-app-layout>
    <x-slot name="title">Peminjaman</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="loans-data" type="application/json">@json($rows)</script>
        <div x-data="{
            rows: JSON.parse(document.getElementById('loans-data').textContent),
            query: '', statusFilter: '', sortKey: 'loan_date_iso', sortDir: 'desc', page: 1, perPage: 10,
            deleteOpen: false, deleteName: '', deleteAction: '',
            get filtered() { const q=this.query.trim().toLowerCase(); let data=this.rows; if(q) data=data.filter(r=>r.search.includes(q)); if(this.statusFilter) data=data.filter(r=>r.status_value===this.statusFilter); const dir=this.sortDir==='asc'?1:-1; return [...data].sort((a,b)=>String(a[this.sortKey]).localeCompare(String(b[this.sortKey]),'id',{numeric:true})*dir); },
            get totalFiltered(){ return this.filtered.length; }, get totalPages(){ return Math.max(1, Math.ceil(this.totalFiltered/this.perPage)); },
            get paged(){ const s=(this.page-1)*this.perPage; return this.filtered.slice(s,s+this.perPage); },
            get rangeStart(){ return this.totalFiltered===0?0:(this.page-1)*this.perPage+1; }, get rangeEnd(){ return Math.min(this.page*this.perPage,this.totalFiltered); },
            sort(key){ if(this.sortKey===key) this.sortDir=this.sortDir==='asc'?'desc':'asc'; else {this.sortKey=key; this.sortDir='asc';} this.page=1; },
            sortMark(key){ return this.sortKey===key ? (this.sortDir==='asc'?'▲':'▼') : ''; }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Sirkulasi</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Peminjaman</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Transaksi pinjam reguler/paket. &bull; {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Dashboard</a>
                    <a href="{{ route('loans.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Tambah Peminjaman</a>
                </div>
            </div>

            <div class="w-full space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Pencarian realtime</label>
                        <input type="text" x-model="query" @input="page=1" placeholder="Ketik nomor pinjam, anggota, petugas, atau status..." class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="w-full sm:w-52">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Status</label>
                        <select x-model="statusFilter" @change="page=1" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <option value="">Semua status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Baris</label>
                        <select x-model.number="perPage" @change="page=1" class="rounded-lg border border-[#d8d8d8] bg-white px-2 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]"><option value="5">5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div><h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Peminjaman</h3><p class="text-[12px] text-[#606060]">Kelola transaksi peminjaman dan akses pengembalian per item.</p></div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]"><tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium"><button type="button" @click="sort('loan_no')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">No. Pinjam <span class="text-[9px] text-[#909090]" x-text="sortMark('loan_no')"></span></button></th>
                                <th class="px-4 py-2.5 text-[11px] font-medium"><button type="button" @click="sort('member')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Anggota <span class="text-[9px] text-[#909090]" x-text="sortMark('member')"></span></button></th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Petugas</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium"><button type="button" @click="sort('loan_date_iso')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Tanggal <span class="text-[9px] text-[#909090]" x-text="sortMark('loan_date_iso')"></span></button></th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Tipe</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Status</th>
                                <th class="px-4 py-2.5 text-right text-[11px] font-medium">Item</th>
                                <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                            </tr></thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="inline-flex rounded-md bg-[#f2f2f2] px-2 py-0.5 font-mono text-[10px] font-medium text-[#606060]" x-text="row.loan_no"></span></td>
                                        <td class="px-4 py-2.5"><div class="truncate font-medium text-[#0f0f0f]" x-text="row.member"></div><div class="truncate text-[11px] text-[#606060]" x-text="row.member_no"></div></td>
                                        <td class="px-4 py-2.5 text-[#606060]" x-text="row.officer"></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]" x-text="row.loan_date"></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="rounded-md bg-[#f2f2f2] px-2 py-0.5 text-[10px] font-medium text-[#606060]" x-text="row.loan_type"></span></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.status_class" x-text="row.status_label"></span></td>
                                        <td class="px-4 py-2.5 text-right font-medium text-[#0f0f0f]" x-text="row.items_count"></td>
                                        <td class="px-4 py-2.5"><div class="flex items-center justify-end gap-1.5">
                                            <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Lihat</a>
                                            <a :href="row.edit_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                            <button type="button" @click="deleteOpen=true; deleteName=row.loan_no; deleteAction=row.delete_url" class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                        </div></td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered===0"><td colspan="8" class="px-5 py-14 text-center"><div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada peminjaman</div><div class="mt-1 text-[12px] text-[#606060]">Buat transaksi peminjaman baru.</div></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>-<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> data</p>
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
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus peminjaman?</h3>
                    <p class="mt-1 text-[12px] text-[#606060]">Peminjaman <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus. (Hanya bisa jika tidak punya item.)</p>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen=false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="deleteAction" method="POST">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button></form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
