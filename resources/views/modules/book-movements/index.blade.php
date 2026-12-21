<x-app-layout>
    <x-slot name="title">Pergerakan Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
            .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
            .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
            .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
            .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
            .select2-search--dropdown .select2-search__field { border: 1px solid #d8d8d8; border-radius: 0.375rem; font-size: 12px; padding: 6px 8px; }
            .select2-search--dropdown .select2-search__field:focus { border-color: #E8604F; outline: none; box-shadow: 0 0 0 1px #E8604F; }
            .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #C9402F; }
        </style>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script id="movement-data" type="application/json">@json($rows)</script>

        <div x-data="bookMovementsTable()" x-init="initSelect()">
            <!-- Header -->
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Pengadaan &amp; Aset BOS</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Pergerakan Buku</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Riwayat mutasi lokasi, kondisi, dan status eksemplar.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] bg-white px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f5f5f5] transition">
                        Dashboard
                    </a>
                </div>
            </div>

            <!-- 4 Ringkasan Statistik -->
            <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-[#e5e5e5] bg-white px-4 py-3 shadow-2xs">
                    <div class="text-[10px] font-medium uppercase tracking-wide text-[#707070]">Total Pergerakan</div>
                    <div class="mt-1 text-[20px] font-bold leading-none text-[#0f0f0f] tabular-nums">{{ $stats['total'] }}</div>
                </div>
                <div class="rounded-xl border border-[#d6efe6] bg-[#f4fbf8] px-4 py-3 shadow-2xs">
                    <div class="text-[10px] font-medium uppercase tracking-wide text-[#23866F]">Buku Masuk</div>
                    <div class="mt-1 text-[20px] font-bold leading-none text-[#23866F] tabular-nums">{{ $stats['in'] }}</div>
                </div>
                <div class="rounded-xl border border-[#dce6fa] bg-[#f5f8ff] px-4 py-3 shadow-2xs">
                    <div class="text-[10px] font-medium uppercase tracking-wide text-[#2f5fb3]">Dipinjam</div>
                    <div class="mt-1 text-[20px] font-bold leading-none text-[#2f5fb3] tabular-nums">{{ $stats['loan'] }}</div>
                </div>
                <div class="rounded-xl border border-[#d9f0df] bg-[#f4fbf6] px-4 py-3 shadow-2xs">
                    <div class="text-[10px] font-medium uppercase tracking-wide text-[#1e7a3d]">Dikembalikan</div>
                    <div class="mt-1 text-[20px] font-bold leading-none text-[#1e7a3d] tabular-nums">{{ $stats['return'] }}</div>
                </div>
            </div>

            <div class="w-full space-y-4">
                <!-- Filter Toolbar -->
                <div class="flex flex-col gap-3 rounded-xl border border-[#e5e5e5] bg-white p-3.5 sm:flex-row sm:items-end shadow-2xs">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Pencarian</label>
                        <input type="text" x-model.debounce.150ms="query" @input="page=1"
                               placeholder="Cari inventaris, barcode, QR, judul buku, jenis, atau petugas..."
                               class="w-full rounded-lg border border-[#d8d8d8] bg-[#fafafa] px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="w-full sm:w-56">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Jenis Pergerakan</label>
                        <select x-ref="typeFilter" class="w-full">
                            <option value=""></option>
                            @foreach ($movementTypes as $type)
                                <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]">Baris</label>
                        <select x-model.number="perPage" @change="page=1"
                                class="rounded-lg border border-[#d8d8d8] bg-white px-2.5 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <option value="10">10 / hal</option>
                            <option value="25">25 / hal</option>
                            <option value="50">50 / hal</option>
                            <option value="100">100 / hal</option>
                        </select>
                    </div>
                </div>

                <!-- Datatable -->
                <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-5 py-3.5">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Pergerakan</h3>
                            <p class="text-[12px] text-[#606060]">Audit trail mutasi eksemplar buku.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">
                            <span x-text="totalFiltered"></span> hasil
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[11px] text-[#606060]">
                                    <th class="px-4 py-2.5 font-medium">
                                        <button type="button" @click="sort('occurred_at_value')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                            Waktu <span class="text-[9px] text-[#909090]" x-text="sortMark('occurred_at_value')"></span>
                                        </button>
                                    </th>
                                    <th class="px-4 py-2.5 font-medium">
                                        <button type="button" @click="sort('book_title')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                            Eksemplar &amp; Judul <span class="text-[9px] text-[#909090]" x-text="sortMark('book_title')"></span>
                                        </button>
                                    </th>
                                    <th class="px-4 py-2.5 font-medium">
                                        <button type="button" @click="sort('type')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                            Jenis <span class="text-[9px] text-[#909090]" x-text="sortMark('type')"></span>
                                        </button>
                                    </th>
                                    <th class="px-4 py-2.5 font-medium">Mutasi Lokasi</th>
                                    <th class="px-4 py-2.5 font-medium">
                                        <button type="button" @click="sort('user')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                            Petugas <span class="text-[9px] text-[#909090]" x-text="sortMark('user')"></span>
                                        </button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]" x-text="row.occurred_at"></td>
                                        <td class="max-w-[280px] px-4 py-2.5">
                                            <template x-if="row.book_url">
                                                <a :href="row.book_url" class="block truncate font-semibold text-[#0f0f0f] hover:text-[#C9402F] hover:underline" :title="row.book_title" x-text="row.book_title"></a>
                                            </template>
                                            <template x-if="!row.book_url">
                                                <div class="truncate font-semibold text-[#0f0f0f]" :title="row.book_title" x-text="row.book_title"></div>
                                            </template>
                                            <div class="mt-0.5 flex items-center gap-1.5 text-[10px] text-[#808080]">
                                                <span class="font-mono font-medium text-[#606060]" x-text="row.inventory_number"></span>
                                                <span x-show="row.notes && row.notes !== '-'" class="truncate" :title="row.notes" x-text="'· ' + row.notes"></span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.type_class" x-text="row.type"></span>
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]" x-text="row.from_to"></td>
                                        <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]" x-text="row.user"></td>
                                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                                            <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] transition">Lihat</a>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada pergerakan buku</div>
                                        <div class="mt-1 text-[12px] text-[#606060]">Pergerakan akan tercatat otomatis dari transaksi.</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Bar -->
                    <div x-show="totalFiltered > 0" class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> data
                        </p>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="page > 1 && page--" :disabled="page === 1"
                                    class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                                Sebelumnya
                            </button>
                            <template x-for="n in visiblePages" :key="n">
                                <button type="button" @click="page = n"
                                        :class="page === n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'"
                                        class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium cursor-pointer"
                                        x-text="n"></button>
                            </template>
                            <button type="button" @click="page < totalPages && page++" :disabled="page === totalPages"
                                    class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                                Berikutnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function bookMovementsTable() {
                return {
                    rows: JSON.parse(document.getElementById('movement-data').textContent || '[]'),
                    query: '',
                    typeFilter: '',
                    sortKey: 'occurred_at_value',
                    sortDir: 'desc',
                    page: 1,
                    perPage: 10,
                    initSelect() {
                        if (typeof window.jQuery === 'undefined' || !window.jQuery.fn || !window.jQuery.fn.select2) {
                            setTimeout(() => this.initSelect(), 80);
                            return;
                        }
                        const self = this;
                        const $el = window.jQuery(this.$refs.typeFilter);
                        if (!$el.length || $el.hasClass('select2-hidden-accessible')) return;
                        $el.select2({ width: '100%', placeholder: 'Semua jenis', allowClear: true });
                        $el.on('change', function () {
                            self.typeFilter = this.value || '';
                            self.page = 1;
                        });
                    },
                    get filtered() {
                        const q = this.query.trim().toLowerCase();
                        let data = this.rows;
                        if (q) data = data.filter(r => r.search && r.search.includes(q));
                        if (this.typeFilter) data = data.filter(r => r.type_value === this.typeFilter);
                        const dir = this.sortDir === 'asc' ? 1 : -1;
                        return [...data].sort((a, b) => String(a[this.sortKey] || '').localeCompare(String(b[this.sortKey] || ''), 'id', { numeric: true }) * dir);
                    },
                    get totalFiltered() { return this.filtered.length; },
                    get totalPages() { return Math.max(1, Math.ceil(this.totalFiltered / this.perPage)); },
                    get paged() {
                        if (this.page > this.totalPages) this.page = this.totalPages;
                        const s = (this.page - 1) * this.perPage;
                        return this.filtered.slice(s, s + this.perPage);
                    },
                    get rangeStart() { return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1; },
                    get rangeEnd() { return Math.min(this.page * this.perPage, this.totalFiltered); },
                    get visiblePages() {
                        const total = this.totalPages;
                        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
                        const start = Math.max(1, Math.min(this.page - 2, total - 4));
                        const end = Math.min(total, start + 4);
                        return Array.from({ length: end - start + 1 }, (_, i) => start + i);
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
                        return this.sortKey === key ? (this.sortDir === 'asc' ? '↑' : '↓') : '↕';
                    }
                };
            }
        </script>
    </x-app-shell>
</x-app-layout>
