@php
    $statusBadge = [
        'dipinjam' => 'bg-[#eef4ff] text-[#3056a0]',
        'dikembalikan' => 'bg-[#e9f7ee] text-[#1e7a3d]',
        'terlambat' => 'bg-[#fdf2f1] text-[#c0392b]',
        'hilang' => 'bg-[#f2f2f2] text-[#606060]',
    ];

    $rows = $loanItems->map(function ($item) use ($statusBadge) {
        $statusValue = $item->status?->value ?? '';
        $fineAmount = $item->fine?->amount;

        return [
            'id' => $item->id,
            'loan_no' => $item->loan?->loan_no ?? '-',
            'member' => $item->loan?->member?->name ?? '-',
            'book_title' => $item->bookCopy?->book?->title ?? '-',
            'inventory_number' => $item->bookCopy?->inventory_number ?? '',
            'due_date' => $item->due_date?->format('d M Y') ?? '-',
            'due_date_iso' => $item->due_date?->toDateString() ?? '',
            'returned_at' => $item->returned_at?->format('d M Y') ?? '-',
            'returned_at_iso' => $item->returned_at?->toDateString() ?? '',
            'renewal_count' => (int) $item->renewal_count,
            'status_label' => $item->status?->label() ?? '-',
            'status_class' => $statusBadge[$statusValue] ?? 'bg-[#f2f2f2] text-[#606060]',
            'fine_amount' => is_null($fineAmount) ? '-' : 'Rp '.number_format((float) $fineAmount, 0, ',', '.'),
            'search' => mb_strtolower(implode(' ', array_filter([
                $item->loan?->loan_no,
                $item->loan?->member?->name,
                $item->bookCopy?->book?->title,
                $item->bookCopy?->inventory_number,
                $item->status?->label(),
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Detail Peminjaman</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="loan-items-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('loan-items-data').textContent),
            query: '',
            sortKey: 'due_date_iso',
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
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Detail Peminjaman</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model LoanItem &bull; {{ $total }} data</p>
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
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="loan-item-search">Pencarian realtime</label>
                        <input id="loan-item-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nomor pinjam, anggota, judul buku, atau nomor induk..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="loan-item-per-page">Baris</label>
                            <select id="loan-item-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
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
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Detail Peminjaman</h3>
                            <p class="text-[12px] text-[#606060]">Item buku per transaksi beserta jatuh tempo dan denda.</p>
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
                                        <button type="button" @click="sort('book_title')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Buku <span class="text-[9px] text-[#909090]" x-text="sortMark('book_title')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('due_date_iso')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Jatuh Tempo <span class="text-[9px] text-[#909090]" x-text="sortMark('due_date_iso')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('returned_at_iso')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Dikembalikan <span class="text-[9px] text-[#909090]" x-text="sortMark('returned_at_iso')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('renewal_count')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Perpanjangan <span class="text-[9px] text-[#909090]" x-text="sortMark('renewal_count')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('status_label')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Status <span class="text-[9px] text-[#909090]" x-text="sortMark('status_label')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">
                                        <button type="button" @click="sort('fine_amount')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Denda <span class="text-[9px] text-[#909090]" x-text="sortMark('fine_amount')"></span></button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="inline-flex rounded-md bg-[#f2f2f2] px-2 py-0.5 font-mono text-[10px] font-medium text-[#606060]" x-text="row.loan_no"></span>
                                        </td>
                                        <td class="max-w-[320px] px-4 py-2.5">
                                            <div class="min-w-0">
                                                <div class="truncate font-medium text-[#0f0f0f]" :title="row.book_title" x-text="row.book_title"></div>
                                                <div class="truncate text-[11px] text-[#606060]" x-text="row.inventory_number"></div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.due_date"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.returned_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]"><span x-text="row.renewal_count"></span> kali</td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.status_class" x-text="row.status_label"></span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-right text-[#0f0f0f]" x-text="row.fine_amount"></td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Belum ada detail peminjaman'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Item peminjaman akan muncul di sini.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> item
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
