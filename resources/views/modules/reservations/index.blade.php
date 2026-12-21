@php
    $statusLabels = [
        'menunggu' => 'Menunggu',
        'siap_diambil' => 'Siap Diambil',
        'dipenuhi' => 'Dipenuhi',
        'kadaluarsa' => 'Kadaluarsa',
        'batal' => 'Batal',
    ];
    $statusBadge = [
        'menunggu' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'siap_diambil' => 'bg-[#eef4ff] text-[#3056a0]',
        'dipenuhi' => 'bg-[#e9f7ee] text-[#1e7a3d]',
        'kadaluarsa' => 'bg-[#f2f2f2] text-[#606060]',
        'batal' => 'bg-[#fdf2f1] text-[#c0392b]',
    ];

    $rows = $reservations->map(function ($reservation) use ($statusLabels, $statusBadge) {
        $statusValue = $reservation->status?->value ?? '';
        $statusLabel = $statusLabels[$statusValue] ?? '-';

        return [
            'id' => $reservation->id,
            'book_title' => $reservation->book?->title ?? '-',
            'member' => $reservation->member?->name ?? '-',
            'member_no' => $reservation->member?->member_no ?? '',
            'inventory_number' => $reservation->bookCopy?->inventory_number ?? '-',
            'queued_at' => $reservation->queued_at?->format('d M Y H:i') ?? '-',
            'queued_iso' => $reservation->queued_at?->format('Y-m-d H:i:s') ?? '',
            'ready_at' => $reservation->ready_at?->format('d M Y H:i') ?? '-',
            'expires_at' => $reservation->expires_at?->format('d M Y H:i') ?? '-',
            'status_label' => $statusLabel,
            'status_class' => $statusBadge[$statusValue] ?? 'bg-[#f2f2f2] text-[#606060]',
            'search' => mb_strtolower(implode(' ', array_filter([
                $reservation->book?->title,
                $reservation->member?->name,
                $reservation->member?->member_no,
                $reservation->bookCopy?->inventory_number,
                $statusLabel,
                $reservation->note,
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Reservasi</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="reservations-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('reservations-data').textContent),
            query: '',
            sortKey: 'queued_iso',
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
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Reservasi</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model Reservation &bull; {{ $total }} data</p>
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
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="reservation-search">Pencarian realtime</label>
                        <input id="reservation-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik judul buku, anggota, atau status reservasi..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="reservation-per-page">Baris</label>
                            <select id="reservation-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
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
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Reservasi</h3>
                            <p class="text-[12px] text-[#606060]">Antrean pemesanan buku yang sedang tidak tersedia.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('book_title')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Buku <span class="text-[9px] text-[#909090]" x-text="sortMark('book_title')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('member')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Anggota <span class="text-[9px] text-[#909090]" x-text="sortMark('member')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('queued_iso')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Antre <span class="text-[9px] text-[#909090]" x-text="sortMark('queued_iso')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Siap Diambil</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kedaluwarsa</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('status_label')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Status <span class="text-[9px] text-[#909090]" x-text="sortMark('status_label')"></span></button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="max-w-[300px] px-4 py-2.5"><div class="truncate font-medium text-[#0f0f0f]" :title="row.book_title" x-text="row.book_title"></div></td>
                                        <td class="px-4 py-2.5">
                                            <div class="min-w-0">
                                                <div class="truncate font-medium text-[#0f0f0f]" x-text="row.member"></div>
                                                <div class="truncate text-[11px] text-[#606060]" x-text="row.member_no"></div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] text-[#606060]" x-text="row.inventory_number"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.queued_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.ready_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.expires_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.status_class" x-text="row.status_label"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Belum ada reservasi'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Antrean reservasi buku akan muncul di sini.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> reservasi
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
