<x-app-layout>
    <x-slot name="title">Pengembalian Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="return-items-data" type="application/json">@json($rows)</script>
        <div x-data="{
            rows: JSON.parse(document.getElementById('return-items-data').textContent),
            query: '', page: 1, perPage: 10,
            get filtered() { const q=this.query.trim().toLowerCase(); let data=this.rows; if(q) data=data.filter(r=>r.search.includes(q)); return data; },
            get totalFiltered(){ return this.filtered.length; }, get totalPages(){ return Math.max(1, Math.ceil(this.totalFiltered/this.perPage)); },
            get paged(){ const s=(this.page-1)*this.perPage; return this.filtered.slice(s,s+this.perPage); },
            get rangeStart(){ return this.totalFiltered===0?0:(this.page-1)*this.perPage+1; }, get rangeEnd(){ return Math.min(this.page*this.perPage,this.totalFiltered); }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Sirkulasi</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Pengembalian Buku</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Proses pengembalian item yang masih dipinjam/terlambat.</p>
                </div>
                <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Ke Peminjaman</a>
            </div>

            <div class="w-full space-y-4">
                @if ($selectedItem)
                    @php $selOverdue = $selectedItem->due_date && $selectedItem->due_date->isPast(); @endphp
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Proses Pengembalian</h3>
                        <p class="mb-3 text-[11px] text-[#606060]">Konfirmasi pengembalian untuk item terpilih.</p>
                        <div class="mb-4 grid grid-cols-1 gap-3 rounded-lg border border-[#efefef] bg-[#fafafa] p-3 text-[12px] sm:grid-cols-2 lg:grid-cols-4">
                            <div><div class="text-[11px] text-[#606060]">No. Pinjam</div><div class="font-mono font-medium text-[#0f0f0f]">{{ $selectedItem->loan?->loan_no ?: '-' }}</div></div>
                            <div><div class="text-[11px] text-[#606060]">Anggota</div><div class="font-medium text-[#0f0f0f]">{{ $selectedItem->loan?->member?->name ?: '-' }}</div></div>
                            <div class="sm:col-span-2"><div class="text-[11px] text-[#606060]">Buku / Eksemplar</div><div class="font-medium text-[#0f0f0f]">{{ $selectedItem->bookCopy?->book?->title ?: '-' }}</div><div class="font-mono text-[10px] text-[#909090]">{{ $selectedItem->bookCopy?->inventory_number ?: '-' }}</div></div>
                            <div><div class="text-[11px] text-[#606060]">Jatuh Tempo</div><div class="font-medium {{ $selOverdue ? 'text-[#c0392b]' : 'text-[#0f0f0f]' }}">{{ $selectedItem->due_date?->translatedFormat('d M Y') ?: '-' }} @if($selOverdue)<span class="ml-1 rounded bg-[#fdf2f1] px-1.5 py-0.5 text-[10px] font-semibold text-[#c0392b]">Terlambat</span>@endif</div></div>
                        </div>
                        @if ($errors->any())
                            <div class="mb-3 rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3"><ul class="list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                        @endif
                        <form method="POST" action="{{ route('loan-returns.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @csrf
                            <input type="hidden" name="loan_item_id" value="{{ $selectedItem->id }}">
                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="returned_at">Tanggal Kembali <span class="text-[#c0392b]">*</span></label>
                                <input id="returned_at" name="returned_at" type="date" value="{{ old('returned_at', $today) }}" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="return_condition">Kondisi Buku <span class="text-[#c0392b]">*</span></label>
                                <select id="return_condition" name="return_condition" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition->value }}" @selected(old('return_condition', $selectedItem->bookCopy?->condition?->value ?? 'baik') === $condition->value)>{{ $condition->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="adjust_note">Catatan</label>
                                <textarea id="adjust_note" name="adjust_note" rows="2" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Catatan pengembalian (opsional)">{{ old('adjust_note') }}</textarea>
                            </div>
                            <div class="sm:col-span-2 flex items-center justify-end gap-2">
                                <a href="{{ route('loan-returns.index') }}" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
                                <button type="submit" class="inline-flex items-center rounded-lg bg-[#23866F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#1c6f5c]">Simpan Pengembalian</button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-[#d8d8d8] bg-[#fafafa] px-4 py-4 text-[12px] text-[#606060]">Pilih item dari daftar di bawah (atau klik <span class="font-medium text-[#0f0f0f]">Proses Pengembalian</span> dari halaman detail peminjaman) untuk memproses pengembalian.</div>
                @endif

                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Cari item dipinjam</label>
                        <input type="text" x-model="query" @input="page=1" placeholder="Ketik no. pinjam, anggota, judul, atau inventaris..." class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Baris</label>
                        <select x-model.number="perPage" @change="page=1" class="rounded-lg border border-[#d8d8d8] bg-white px-2 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]"><option value="5">5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div><h3 class="text-[14px] font-semibold text-[#0f0f0f]">Item Belum Dikembalikan</h3><p class="text-[12px] text-[#606060]">Status dipinjam / terlambat.</p></div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]"><tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Peminjaman</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Anggota</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Buku / Eksemplar</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Jatuh Tempo</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Status</th>
                                <th class="px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                            </tr></thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="font-mono text-[10px] font-medium text-[#606060]" x-text="row.loan_no"></span></td>
                                        <td class="px-4 py-2.5"><div class="font-medium text-[#0f0f0f]" x-text="row.member"></div><div class="text-[10px] text-[#909090]" x-text="row.member_no"></div></td>
                                        <td class="px-4 py-2.5"><div class="font-medium text-[#0f0f0f]" x-text="row.book_title"></div><div class="font-mono text-[10px] text-[#909090]" x-text="row.inventory_number"></div></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap" :class="row.is_overdue ? 'text-[#c0392b] font-medium' : 'text-[#606060]'" x-text="row.due_date"></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.status_class" x-text="row.status_label"></span></td>
                                        <td class="px-4 py-2.5 text-right"><a :href="row.select_url" class="inline-flex items-center rounded-lg bg-[#C9402F] px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-[#b73728]">Pilih</a></td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered===0"><td colspan="6" class="px-5 py-14 text-center"><div class="text-[13px] font-medium text-[#0f0f0f]">Tidak ada item yang perlu dikembalikan</div><div class="mt-1 text-[12px] text-[#606060]">Semua peminjaman sudah dikembalikan.</div></td></tr>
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
        </div>
    </x-app-shell>
</x-app-layout>
