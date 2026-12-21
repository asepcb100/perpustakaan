@php
    $rows = $fines->map(function ($fine) {
        $loanItem = $fine->loanItem;
        $member = $loanItem?->loan?->member;
        $book = $loanItem?->bookCopy?->book;

        return [
            'id' => $fine->id,
            'loan_no' => $loanItem?->loan?->loan_no ?? '-',
            'member' => $member?->name ?? '-',
            'member_no' => $member?->member_no ?? '',
            'book_title' => $book?->title ?? '-',
            'late_days' => (int) $fine->late_days,
            'rate' => 'Rp '.number_format((float) $fine->rate_applied, 0, ',', '.'),
            'rate_sort' => (float) $fine->rate_applied,
            'admin_fee' => 'Rp '.number_format((float) $fine->admin_fee, 0, ',', '.'),
            'admin_sort' => (float) $fine->admin_fee,
            'amount' => 'Rp '.number_format((float) $fine->amount, 0, ',', '.'),
            'amount_sort' => (float) $fine->amount,
            'paid_label' => $fine->is_paid ? 'Lunas' : 'Belum Lunas',
            'paid_class' => $fine->is_paid ? 'bg-[#e9f7ee] text-[#1e7a3d]' : 'bg-[#FEF3D6] text-[#8a5a10]',
            'paid_sort' => $fine->is_paid ? 'Lunas' : 'Belum Lunas',
            'search' => mb_strtolower(implode(' ', array_filter([
                $loanItem?->loan?->loan_no,
                $member?->name,
                $member?->member_no,
                $book?->title,
                $fine->is_paid ? 'lunas' : 'belum lunas',
                $fine->waived_reason,
                $fine->notes,
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Denda</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="fines-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('fines-data').textContent),
            query: '',
            sortKey: 'amount_sort',
            sortDir: 'desc',
            page: 1,
            perPage: 10,
            get filtered() {
                const q = this.query.trim().toLowerCase();
                let data = this.rows;
                if (q) {
                    data = data.filter((row) => row.search.includes(q));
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
                    <p class="mb-1 text-[11px] text-[#606060]">Sirkulasi</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Denda</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model Fine &bull; {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Dashboard
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="fine-search">Pencarian realtime</label>
                        <input id="fine-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nomor pinjam, anggota, buku, atau status bayar..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="fine-per-page">Baris</label>
                            <select id="fine-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <button type="button" x-show="query !== ''" x-cloak @click="query = ''; onSearch()" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</button>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Denda</h3>
                            <p class="text-[12px] text-[#606060]">Denda keterlambatan dan administrasi peminjaman.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('loan_no')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">No. Pinjam <span class="text-[9px] text-[#909090]" x-text="sortMark('loan_no')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('member')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Anggota <span class="text-[9px] text-[#909090]" x-text="sortMark('member')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('book_title')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Buku <span class="text-[9px] text-[#909090]" x-text="sortMark('book_title')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('late_days')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Terlambat <span class="text-[9px] text-[#909090]" x-text="sortMark('late_days')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('rate_sort')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Tarif/Hari <span class="text-[9px] text-[#909090]" x-text="sortMark('rate_sort')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('admin_sort')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Admin <span class="text-[9px] text-[#909090]" x-text="sortMark('admin_sort')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('amount_sort')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Total <span class="text-[9px] text-[#909090]" x-text="sortMark('amount_sort')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('paid_sort')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Status <span class="text-[9px] text-[#909090]" x-text="sortMark('paid_sort')"></span></button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="inline-flex rounded-md bg-[#f2f2f2] px-2 py-0.5 font-mono text-[10px] font-medium text-[#606060]" x-text="row.loan_no"></span>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="min-w-0">
                                                <div class="truncate font-medium text-[#0f0f0f]" x-text="row.member"></div>
                                                <div class="truncate text-[11px] text-[#606060]" x-text="row.member_no"></div>
                                            </div>
                                        </td>
                                        <td class="max-w-[260px] px-4 py-2.5 text-[#606060]"><div class="truncate" :title="row.book_title" x-text="row.book_title"></div></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]"><span x-text="row.late_days"></span> hari</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.rate"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.admin_fee"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 font-semibold text-[#0f0f0f]" x-text="row.amount"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.paid_class" x-text="row.paid_label"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="8" class="px-5 py-14 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Belum ada denda'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Denda keterlambatan akan muncul di sini.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> denda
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
        </div>
    </x-app-shell>
</x-app-layout>
