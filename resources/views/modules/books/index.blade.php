@php
    $formatOptions = collect($formats)->map(fn ($format) => [
        'value' => $format->value,
        'label' => $format->label(),
    ])->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="books-initial" type="application/json">@json($initialPayload)</script>
        <script id="book-formats" type="application/json">@json($formatOptions)</script>

        <div x-data="booksIndexApp()">
            <!-- Header -->
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Katalog &amp; Koleksi</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Buku</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">
                        {{ $total }} judul &bull; {{ $totalCopies }} eksemplar
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Toggle Mode Preview / List Datatable -->
                    <div class="inline-flex rounded-full border border-[#d8d8d8] bg-white p-0.5 shadow-2xs" role="group" aria-label="Mode tampilan">
                        <button type="button"
                                @click="setViewMode('table')"
                                :class="viewMode === 'table' ? 'bg-[#0f0f0f] text-white' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold transition cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                            List Datatable
                        </button>
                        <button type="button"
                                @click="setViewMode('preview')"
                                :class="viewMode === 'preview' ? 'bg-[#C9402F] text-white' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold transition cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            Mode Preview
                        </button>
                    </div>

                    <a href="{{ route('books.import.create') }}" class="inline-flex items-center gap-1.5 rounded-full border border-[#d3d3d3] bg-white px-3.5 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        Import
                    </a>
                    <a href="{{ route('books.create') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                        Tambah Buku
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <!-- Filter Bar (Server-side tanpa reload) -->
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 lg:flex-row lg:items-end shadow-2xs">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="book-search">Pencarian (Server-side)</label>
                        <div class="relative">
                            <input id="book-search" type="text" x-model="query" @input.debounce.300ms="fetchBooks(1)"
                                   placeholder="Ketik judul, penulis, ISBN, penerbit, kategori, atau rak..."
                                   class="w-full rounded-lg border border-[#d8d8d8] bg-[#fafafa] py-2 pl-3 pr-8 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <svg x-show="loading" x-cloak class="animate-spin absolute right-2.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#C9402F]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="book-category">Kategori</label>
                            <select id="book-category" x-model="categoryFilter" @change="fetchBooks(1)"
                                    class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2.5 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="book-format">Format</label>
                            <select id="book-format" x-model="formatFilter" @change="fetchBooks(1)"
                                    class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2.5 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="">Semua</option>
                                <template x-for="format in formats" :key="format.value">
                                    <option :value="format.value" x-text="format.label"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="book-per-page">Baris</label>
                            <select id="book-per-page" x-model.number="perPage" @change="fetchBooks(1)"
                                    class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2.5 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="10">10</option>
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <button type="button" x-show="query !== '' || formatFilter !== '' || categoryFilter !== ''" x-cloak
                                @click="resetFilters()"
                                class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- MODE 1: LIST DATATABLE -->
                <div x-show="viewMode === 'table'" class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex flex-col gap-2 border-b border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Buku</h3>
                            <p class="text-[12px] text-[#606060]">Judul, klasifikasi, dan jumlah eksemplar.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div x-show="selectedIds.length > 0" x-cloak class="flex items-center gap-2">
                                <span class="text-[11px] text-[#606060]"><span class="font-semibold text-[#0f0f0f]" x-text="selectedIds.length"></span> dipilih</span>
                                <button type="button" @click="bulkDeleteOpen = true" class="inline-flex items-center gap-1.5 rounded-lg bg-[#c0392b] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#a93226] cursor-pointer">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    Hapus Terpilih
                                </button>
                                <button type="button" @click="selectedIds = []" class="text-[11px] font-medium text-[#606060] hover:text-[#0f0f0f] cursor-pointer">Batal</button>
                            </div>
                            <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">
                                <span x-text="meta.total"></span> hasil
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="w-10 px-3 py-2.5">
                                        <input type="checkbox" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]"
                                               :checked="allSelectableChecked"
                                               :indeterminate.prop="someSelectableChecked"
                                               @change="toggleSelectAll($event.target.checked)"
                                               :disabled="selectableRows.length === 0"
                                               aria-label="Pilih semua">
                                    </th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('title')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">Judul <span class="text-[9px] text-[#909090]" x-text="sortMark('title')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Penerbit</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('year')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">Tahun <span class="text-[9px] text-[#909090]" x-text="sortMark('year')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kategori</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Rak</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('copies_count')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">Eksemplar <span class="text-[9px] text-[#909090]" x-text="sortMark('copies_count')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]" :class="loading ? 'opacity-60' : ''">
                                <template x-for="row in rows" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]" :class="isSelected(row.id) ? 'bg-[#FFF8F7]' : ''">
                                        <td class="px-3 py-2.5">
                                            <input type="checkbox" class="h-4 w-4 rounded border-[#cfcfcf] text-[#C9402F] focus:ring-[#E8604F]"
                                                   :checked="isSelected(row.id)"
                                                   @change="toggleRow(row, $event.target.checked)"
                                                   :title="row.has_loan_history ? 'Buku memiliki riwayat peminjaman (tetap bisa dipilih, tapi tidak bisa dihapus)' : 'Pilih buku'"
                                                   aria-label="Pilih baris">
                                        </td>
                                        <td class="max-w-[300px] px-4 py-2.5">
                                            <div class="flex items-start gap-2.5">
                                                <template x-if="row.cover_url">
                                                    <img :src="row.cover_url" :alt="row.title" class="mt-0.5 h-10 w-7 shrink-0 rounded object-cover border border-[#e5e5e5]">
                                                </template>
                                                <template x-if="!row.cover_url">
                                                    <span class="mt-0.5 flex h-10 w-7 shrink-0 items-center justify-center rounded bg-[#C9402F]/10 text-[#C9402F]">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                    </span>
                                                </template>
                                                <div class="min-w-0">
                                                    <a :href="row.show_url" class="block truncate font-medium text-[#0f0f0f] hover:text-[#C9402F] hover:underline" :title="row.title" x-text="row.title"></a>
                                                    <div class="truncate text-[11px] text-[#606060]">
                                                        <span x-text="row.author"></span>
                                                        <template x-if="row.year"><span> &middot; <span x-text="row.year"></span></span></template>
                                                        <span x-show="row.is_reference" class="ml-1 rounded bg-[#FEF3D6] px-1.5 py-0.5 text-[9px] font-semibold text-[#8a5a10]">Referensi</span>
                                                        <span x-show="row.has_loan_history" class="ml-1 rounded bg-[#f2f2f2] px-1.5 py-0.5 text-[9px] font-semibold text-[#666]">Ada riwayat pinjam</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]" x-text="row.publisher"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.year"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]" x-text="row.category"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.shelf"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">
                                            <span x-text="row.copies_count"></span> eks.
                                            <span class="block text-[10px] text-[#23866F]" x-text="row.available_copies + ' di rak'"></span>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a :href="row.show_url" class="inline-flex items-center gap-1 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Lihat</a>
                                                <a :href="row.edit_url" class="inline-flex items-center gap-1 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</a>
                                                <button type="button" @click="openDelete(row)" :disabled="row.has_loan_history" :class="row.has_loan_history ? 'opacity-40 cursor-not-allowed' : 'hover:bg-[#fbe4e0] cursor-pointer'" class="inline-flex items-center gap-1 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b]" :title="row.has_loan_history ? 'Tidak bisa dihapus: ada riwayat peminjaman' : 'Hapus'">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="rows.length === 0">
                                    <td colspan="8" class="px-5 py-14 text-center">
                                        <div class="text-[13px] font-medium text-[#0f0f0f]">Buku tidak ditemukan</div>
                                        <div class="mt-1 text-[12px] text-[#606060]">Coba ubah kata kunci pencarian atau filter.</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- MODE 2: PREVIEW KATALOG (GAYA /katalog, SERVER-SIDE TANPA RELOAD) -->
                <div x-show="viewMode === 'preview'" x-cloak>
                    <div x-show="rows.length === 0" class="rounded-2xl border border-[#e5e5e5] bg-white px-6 py-16 text-center">
                        <p class="text-sm font-bold text-[#0f0f0f]">Buku tidak ditemukan</p>
                        <p class="mt-1 text-xs text-[#606060]">Coba ubah kata kunci pencarian atau filter.</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5" :class="loading ? 'opacity-60' : ''">
                        <template x-for="row in rows" :key="row.id">
                            <div class="group relative flex flex-col rounded-2xl bg-white border border-[#e5e5e5] p-3 sm:p-4 hover:border-blue-300 hover:shadow-[0_12px_28px_rgba(15,23,42,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                                <!-- Area Sampul -->
                                <a :href="row.show_url" class="relative rounded-xl overflow-hidden pt-5 px-4 flex justify-center items-end bg-slate-50 border border-slate-100">
                                    <span class="absolute top-2 right-2 z-10 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide"
                                          :class="formatChipClass(row)"
                                          x-text="row.is_reference ? 'Referensi' : row.format"></span>

                                    <div class="relative w-[78%] aspect-[3/4] rounded-t-md overflow-hidden shadow-[0_-4px_16px_rgba(15,23,42,0.14)] group-hover:scale-[1.03] origin-bottom transition-transform duration-300 bg-slate-100">
                                        <img :src="row.cover_url || 'https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                             :alt="row.title"
                                             loading="lazy"
                                             onerror="this.src='https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                             class="w-full h-full object-cover">
                                        <div class="absolute inset-y-0 left-0 w-2 bg-gradient-to-r from-black/15 to-transparent"></div>
                                    </div>
                                </a>

                                <!-- Info Buku -->
                                <div class="flex flex-col flex-1 pt-3.5">
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold text-slate-700 bg-slate-100"
                                              x-text="row.grade_level"></span>
                                        <span x-show="row.shelf && row.shelf !== '-'"
                                              class="px-2 py-0.5 rounded-md text-[10px] font-medium text-slate-500 bg-slate-50 border border-slate-200/70"
                                              x-text="'Rak ' + row.shelf"></span>
                                    </div>

                                    <a :href="row.show_url"
                                       class="mt-2 text-[13px] sm:text-[14px] font-bold text-slate-900 hover:text-[#C9402F] transition line-clamp-2 leading-snug min-h-[2.5em]"
                                       x-text="row.title"></a>

                                    <p class="mt-1 text-[11px] text-slate-500 truncate" x-text="row.author"></p>
                                    <div class="mt-0.5 flex items-center gap-1.5 text-[10px] text-slate-400 truncate">
                                        <span class="truncate" x-text="row.publisher"></span>
                                        <span x-show="row.year && row.year !== '-'" class="shrink-0">&middot;</span>
                                        <span x-show="row.year && row.year !== '-'" class="shrink-0" x-text="row.year"></span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 truncate" x-text="row.category"></p>

                                    <!-- Footer: Ketersediaan + Aksi cepat -->
                                    <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-slate-100">
                                        <span class="flex items-center gap-1.5 text-[11px] font-semibold" :class="statusClass(row)">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            <span x-text="statusLabel(row)"></span>
                                        </span>
                                        <div class="flex items-center gap-1">
                                            <a :href="row.edit_url" title="Edit"
                                               class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 flex items-center justify-center transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                            </a>
                                            <button type="button" @click="openDelete(row)" title="Hapus"
                                                    class="w-7 h-7 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] text-[#c0392b] hover:bg-[#fbe4e0] flex items-center justify-center transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Pagination Bar (Shared untuk Tabel & Preview, Server-side) -->
                <div x-show="meta.total > 0"
                     class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[11px] text-[#606060]">
                        Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="meta.from"></span>–<span class="font-medium text-[#0f0f0f]" x-text="meta.to"></span>
                        dari <span class="font-medium text-[#0f0f0f]" x-text="meta.total"></span> buku
                    </p>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="meta.current_page > 1 && fetchBooks(meta.current_page - 1)"
                                :disabled="meta.current_page <= 1 || loading"
                                class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                            Sebelumnya
                        </button>
                        <template x-for="n in visiblePages" :key="n">
                            <button type="button" @click="fetchBooks(n)" :disabled="loading"
                                    :class="meta.current_page === n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'"
                                    class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium cursor-pointer"
                                    x-text="n"></button>
                        </template>
                        <button type="button" @click="meta.current_page < meta.last_page && fetchBooks(meta.current_page + 1)"
                                :disabled="meta.current_page >= meta.last_page || loading"
                                class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                            Berikutnya
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Konfirmasi Hapus -->
            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="deleteOpen = false"></div>
                <div x-show="deleteOpen" x-transition @keydown.escape.window="deleteOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus buku?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Buku <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus permanen. Buku yang memiliki riwayat peminjaman atau sedang dipinjam tidak dapat dihapus.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Konfirmasi Hapus Massal -->
            <div x-show="bulkDeleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="bulkDeleteOpen = false"></div>
                <div x-show="bulkDeleteOpen" x-transition @keydown.escape.window="bulkDeleteOpen = false" class="relative w-full max-w-md rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus buku terpilih?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]"><span class="font-medium text-[#0f0f0f]" x-text="selectedIds.length"></span> buku akan dihapus. Buku dengan riwayat peminjaman/sedang dipinjam akan dilewati.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('books.bulk-destroy') }}" class="mt-5">
                        @csrf
                        @method('DELETE')
                        <template x-for="id in selectedIds" :key="'del-'+id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" @click="bulkDeleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Ya, Hapus Terpilih</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function booksIndexApp() {
                const initial = JSON.parse(document.getElementById('books-initial').textContent || '{}');
                const formats = JSON.parse(document.getElementById('book-formats').textContent || '[]');
                const savedMode = localStorage.getItem('simpus_books_view_mode');

                return {
                    rows: initial.rows || [],
                    meta: initial.meta || { current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0 },
                    formats: formats,
                    viewMode: savedMode === 'preview' ? 'preview' : 'table',
                    query: '',
                    categoryFilter: '',
                    formatFilter: '',
                    sortKey: 'created_at',
                    sortDir: 'desc',
                    perPage: (initial.meta && initial.meta.per_page) ? initial.meta.per_page : 10,
                    loading: false,
                    deleteOpen: false,
                    deleteName: '',
                    deleteAction: '',
                    bulkDeleteOpen: false,
                    selectedIds: [],
                    setViewMode(mode) {
                        this.viewMode = mode;
                        localStorage.setItem('simpus_books_view_mode', mode);
                    },
                    get selectableRows() {
                        return this.rows;
                    },
                    get allSelectableChecked() {
                        return this.selectableRows.length > 0 && this.selectableRows.every(r => this.selectedIds.includes(r.id));
                    },
                    get someSelectableChecked() {
                        const count = this.selectableRows.filter(r => this.selectedIds.includes(r.id)).length;
                        return count > 0 && count < this.selectableRows.length;
                    },
                    isSelected(id) {
                        return this.selectedIds.includes(id);
                    },
                    toggleRow(row, checked) {
                        if (checked) {
                            if (!this.selectedIds.includes(row.id)) this.selectedIds.push(row.id);
                        } else {
                            this.selectedIds = this.selectedIds.filter(id => id !== row.id);
                        }
                    },
                    toggleSelectAll(checked) {
                        const ids = this.selectableRows.map(r => r.id);
                        if (checked) {
                            ids.forEach(id => { if (!this.selectedIds.includes(id)) this.selectedIds.push(id); });
                        } else {
                            this.selectedIds = this.selectedIds.filter(id => !ids.includes(id));
                        }
                    },
                    async fetchBooks(targetPage = 1) {
                        this.loading = true;
                        try {
                            const params = new URLSearchParams({
                                page: String(targetPage),
                                per_page: String(this.perPage),
                                sort: this.sortKey,
                                dir: this.sortDir,
                            });
                            if (this.query.trim()) params.set('q', this.query.trim());
                            if (this.formatFilter) params.set('format', this.formatFilter);
                            if (this.categoryFilter) params.set('category_id', this.categoryFilter);

                            const res = await fetch("{{ route('books.index') }}?" + params.toString(), {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                            });
                            if (res.ok) {
                                const data = await res.json();
                                this.rows = data.rows || [];
                                this.meta = data.meta || this.meta;
                                const visibleIds = new Set(this.rows.map(r => r.id));
                                this.selectedIds = this.selectedIds.filter(id => visibleIds.has(id));
                            }
                        } finally {
                            this.loading = false;
                        }
                    },
                    resetFilters() {
                        this.query = '';
                        this.categoryFilter = '';
                        this.formatFilter = '';
                        this.selectedIds = [];
                        this.fetchBooks(1);
                    },
                    sort(key) {
                        if (this.sortKey === key) {
                            this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                        } else {
                            this.sortKey = key;
                            this.sortDir = 'asc';
                        }
                        this.fetchBooks(1);
                    },
                    sortMark(key) {
                        return this.sortKey === key ? (this.sortDir === 'asc' ? '▲' : '▼') : '';
                    },
                    get visiblePages() {
                        const total = this.meta.last_page || 1;
                        const current = this.meta.current_page || 1;
                        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
                        const start = Math.max(1, Math.min(current - 2, total - 4));
                        const end = Math.min(total, start + 4);
                        return Array.from({ length: end - start + 1 }, (_, i) => start + i);
                    },
                    formatChipClass(row) {
                        if (row.format_value === 'cetak') {
                            return row.is_reference ? 'bg-emerald-700 text-white' : 'bg-[#1E3A5F] text-white';
                        }
                        return 'bg-amber-100 text-amber-900 border border-amber-200';
                    },
                    statusLabel(row) {
                        if (row.format_value === 'cetak' && row.is_reference) return 'Baca di tempat';
                        if (row.format_value !== 'cetak') return 'Baca online';
                        return row.available_copies > 0 ? 'Tersedia ' + row.available_copies : 'Sedang dipinjam';
                    },
                    statusClass(row) {
                        if (row.format_value === 'cetak' && row.is_reference) return 'text-emerald-600';
                        if (row.format_value !== 'cetak') return 'text-[#2563EB]';
                        return row.available_copies > 0 ? 'text-emerald-600' : 'text-slate-400';
                    },
                    openDelete(row) {
                        if (row.has_loan_history) return;
                        this.deleteName = row.title;
                        this.deleteAction = row.delete_url;
                        this.deleteOpen = true;
                    },
                };
            }
        </script>
    </x-app-shell>
</x-app-layout>
