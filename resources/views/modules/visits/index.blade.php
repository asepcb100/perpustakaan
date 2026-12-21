@php
    $rows = $visits->map(function ($visit) {
        $visitor = $visit->member?->name ?? $visit->visitor_name ?? '-';

        return [
            'id' => $visit->id,
            'visitor' => $visitor,
            'member_no' => $visit->member?->member_no ?? '',
            'visitor_type' => $visit->visitor_type ? ucfirst($visit->visitor_type) : '-',
            'purpose' => $visit->purpose ?: '-',
            'class_name' => $visit->class_name ?: '-',
            'method' => $visit->method?->label() ?? '-',
            'recorder' => $visit->recorder?->name ?? '-',
            'visited_at' => $visit->visited_at?->format('d M Y H:i') ?? '-',
            'visited_iso' => $visit->visited_at?->format('Y-m-d H:i:s') ?? '',
            'edit_url' => route('visits.edit', $visit),
            'search' => mb_strtolower(implode(' ', array_filter([
                $visit->member?->name,
                $visit->member?->member_no,
                $visit->visitor_name,
                $visit->visitor_type,
                $visit->purpose,
                $visit->class_name,
                $visit->method?->label(),
                $visit->recorder?->name,
                $visit->notes,
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Kunjungan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="visits-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('visits-data').textContent),
            query: '',
            sortKey: 'visited_iso',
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
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Kunjungan</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model Visit &bull; {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('visits.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                        Tambah Kunjungan
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="visit-search">Pencarian realtime</label>
                        <input id="visit-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nama pengunjung, tujuan, kelas, atau petugas..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="visit-per-page">Baris</label>
                            <select id="visit-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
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
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Kunjungan</h3>
                            <p class="text-[12px] text-[#606060]">Absensi kunjungan anggota, tamu, dan rombongan.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]"><span x-text="totalFiltered"></span> hasil</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('visitor')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Pengunjung <span class="text-[9px] text-[#909090]" x-text="sortMark('visitor')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('visitor_type')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Tipe <span class="text-[9px] text-[#909090]" x-text="sortMark('visitor_type')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tujuan</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kelas</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('method')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Metode <span class="text-[9px] text-[#909090]" x-text="sortMark('method')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Petugas</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('visited_iso')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Waktu <span class="text-[9px] text-[#909090]" x-text="sortMark('visited_iso')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5">
                                            <div class="min-w-0">
                                                <div class="truncate font-medium text-[#0f0f0f]" x-text="row.visitor"></div>
                                                <div class="truncate text-[11px] text-[#606060]" x-text="row.member_no"></div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="rounded-md bg-[#f2f2f2] px-2 py-0.5 text-[10px] font-medium text-[#606060]" x-text="row.visitor_type"></span>
                                        </td>
                                        <td class="max-w-[220px] px-4 py-2.5 text-[#606060]"><div class="truncate" :title="row.purpose" x-text="row.purpose"></div></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.class_name"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span class="rounded-md bg-[#eef4ff] px-2 py-0.5 text-[10px] font-medium text-[#3056a0]" x-text="row.method"></span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]" x-text="row.recorder"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.visited_at"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <a :href="row.edit_url" class="inline-flex items-center rounded-md border border-[#d3d3d3] px-2.5 py-1 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="8" class="px-5 py-14 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-1a4 4 0 00-4-4H5a4 4 0 00-4 4v1m16 0v-1a4 4 0 00-3-3.87M13 7a4 4 0 11-8 0 4 4 0 018 0zm5 3a3 3 0 100-6"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Belum ada kunjungan'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Data kunjungan akan muncul di sini.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> kunjungan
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
