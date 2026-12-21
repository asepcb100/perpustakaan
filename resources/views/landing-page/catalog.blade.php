@extends('layouts.landing')

@section('content')
<div x-data="catalogEcommerceApp()">

    <!-- ===================================================================== -->
    <!-- HEADER KATALOG: CLEAN EDITORIAL LIGHT + SEARCH                        -->
    <!-- ===================================================================== -->
    <section class="bg-white border-b border-slate-200/80 pt-8 pb-9 sm:pt-10 sm:pb-11">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
            <nav class="text-xs text-slate-500 mb-4 flex items-center gap-1.5" aria-label="Breadcrumb">
                <a href="{{ route('landing-page.index') }}" class="hover:text-[#1E3A5F] transition">Home</a>
                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-900 font-semibold">Katalog Buku</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                <div class="lg:col-span-6">
                    <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#2563EB]">
                        <span class="w-5 h-0.5 rounded-full bg-[#2563EB]"></span>
                        Katalog Koleksi
                    </span>
                    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Temukan Koleksi Buku
                    </h1>
                    <p class="mt-2 text-sm sm:text-[15px] text-slate-500 max-w-lg">
                        Cari buku berdasarkan judul, penulis, ISBN, kategori, atau lokasi rak sesuai data inventaris.
                    </p>
                </div>

                <!-- Search Bar -->
                <div class="lg:col-span-6">
                    <div class="bg-[#FAFAF8] p-1.5 pl-4 rounded-2xl border border-slate-200/90 shadow-sm focus-within:bg-white focus-within:border-[#2563EB] focus-within:ring-4 focus-within:ring-blue-50 flex items-center gap-2 transition">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text"
                               x-model.debounce.200ms="searchQuery"
                               placeholder="Cari judul, penulis, ISBN, kategori, atau rak..."
                               aria-label="Cari buku di katalog"
                               class="w-full py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent">
                        <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''" x-cloak
                                aria-label="Hapus kata kunci"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <span class="hidden sm:inline-flex px-5 py-2.5 rounded-xl bg-[#1E3A5F] text-white text-sm font-semibold shrink-0">
                            Cari
                        </span>
                    </div>

                    <!-- Ringkasan koleksi -->
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] sm:text-xs">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                            <strong class="text-slate-900" x-text="books.length"></strong> judul
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <strong x-text="books.filter(b => b.available_copies > 0).length"></strong> tersedia
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/70 text-amber-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <strong x-text="books.filter(b => isDigital(b)).length"></strong> format digital
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- LAYOUT: SIDEBAR FILTER + GRID BUKU                                    -->
    <!-- ===================================================================== -->
    <section class="bg-[#FAFAF8] py-8 sm:py-12 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">

            <!-- Tombol Filter Mobile -->
            <div class="lg:hidden mb-4 flex items-center justify-between gap-3">
                <button type="button" @click="mobileFilterOpen = !mobileFilterOpen"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                    <span x-text="mobileFilterOpen ? 'Tutup Filter' : 'Filter & Kategori'"></span>
                    <span x-show="activeFilterCount > 0" x-cloak
                          class="w-5 h-5 rounded-full bg-[#1E3A5F] text-white text-[10px] font-bold flex items-center justify-center"
                          x-text="activeFilterCount"></span>
                </button>
                <span class="text-xs text-slate-500">
                    <strong class="text-slate-800" x-text="filteredBooks.length"></strong> buku
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                <!-- ========================================================= -->
                <!-- SIDEBAR FILTER                                            -->
                <!-- ========================================================= -->
                <aside class="lg:col-span-3 lg:sticky lg:top-24 space-y-4"
                       :class="mobileFilterOpen ? 'block' : 'hidden lg:block'">

                    <!-- Kategori -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-3.5">
                            <h2 class="flex items-center gap-2 text-sm font-bold text-slate-900">
                                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                    </svg>
                                </span>
                                Kategori
                            </h2>
                            <button type="button" x-show="hasActiveFilters" x-cloak @click="resetFilters()"
                                    class="text-[11px] font-semibold text-[#2563EB] hover:underline cursor-pointer">
                                Reset
                            </button>
                        </div>

                        <ul class="space-y-1 text-[13px]">
                            <li>
                                <button type="button" @click="selectedCategory = 'all'"
                                        :class="selectedCategory === 'all' ? 'bg-[#1E3A5F] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition cursor-pointer">
                                    <span>Semua Kategori</span>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full"
                                          :class="selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                                          x-text="books.length"></span>
                                </button>
                            </li>
                            <template x-for="cat in categoryList" :key="cat.name">
                                <li>
                                    <button type="button" @click="selectedCategory = cat.name"
                                            :class="selectedCategory === cat.name ? 'bg-[#1E3A5F] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
                                            class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl transition cursor-pointer text-left">
                                        <span class="truncate" x-text="cat.name"></span>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full shrink-0"
                                              :class="selectedCategory === cat.name ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                                              x-text="cat.count"></span>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <!-- Format & Ketersediaan -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-sm space-y-5">
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Format Koleksi</h3>
                            <div class="grid grid-cols-3 p-1 rounded-xl bg-slate-100 border border-slate-200/70">
                                <template x-for="fmt in formats" :key="fmt.value">
                                    <button type="button" @click="filterFormat = fmt.value"
                                            :class="filterFormat === fmt.value ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                            class="py-1.5 rounded-lg text-[11px] font-semibold transition cursor-pointer"
                                            x-text="fmt.label"></button>
                                </template>
                            </div>
                            <p class="mt-2 text-[10px] text-slate-400" x-text="formats.find(f => f.value === filterFormat).hint"></p>
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <label class="flex items-center justify-between gap-3 cursor-pointer">
                                <span>
                                    <span class="block text-xs font-semibold text-slate-800">Hanya yang tersedia</span>
                                    <span class="block text-[10px] text-slate-400">Sembunyikan buku yang sedang dipinjam</span>
                                </span>
                                <span class="relative shrink-0">
                                    <input type="checkbox" x-model="onlyAvailable" class="peer sr-only">
                                    <span class="block w-10 h-6 rounded-full bg-slate-200 peer-checked:bg-emerald-500 transition"></span>
                                    <span class="absolute top-1 left-1 w-4 h-4 rounded-full bg-white shadow transition peer-checked:translate-x-4"></span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Kartu ajakan baca digital -->
                    <a href="{{ route('landing-page.catalog', ['format' => 'digital']) }}"
                       @click.prevent="filterFormat = 'digital'; mobileFilterOpen = false; window.scrollTo({ top: 0, behavior: 'smooth' })"
                       class="hidden lg:block rounded-3xl bg-[#1E3A5F] hover:bg-[#162D4A] p-5 text-white shadow-sm transition group">
                        <span class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        </span>
                        <p class="mt-3 text-sm font-bold">Koleksi Digital (PDF)</p>
                        <p class="mt-1 text-[11px] text-blue-100/80 leading-relaxed">Lihat buku dengan format digital yang dapat dibaca langsung secara online.</p>
                        <span class="mt-3 inline-block text-[11px] font-semibold text-blue-200 group-hover:translate-x-1 transition-transform">Lihat koleksi digital &rarr;</span>
                    </a>
                </aside>

                <!-- ========================================================= -->
                <!-- KONTEN KANAN: TOOLBAR + CHIP FILTER + GRID                -->
                <!-- ========================================================= -->
                <div class="lg:col-span-9">
                    <!-- Toolbar -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-3 mb-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                        <p class="text-xs sm:text-sm text-slate-600">
                            Menampilkan <strong class="text-slate-900" x-text="filteredBooks.length"></strong>
                            dari <strong class="text-slate-900" x-text="books.length"></strong> koleksi
                        </p>

                        <div class="flex items-center gap-2 text-xs">
                            <label for="sort-books" class="text-slate-500">Urutkan</label>
                            <div class="relative">
                                <select id="sort-books" x-model="sortBy"
                                        class="appearance-none pl-3 pr-8 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#2563EB] cursor-pointer">
                                    <option value="popular">Terpopuler</option>
                                    <option value="title_asc">Judul (A – Z)</option>
                                    <option value="stock_desc">Stok Terbanyak</option>
                                    <option value="year_desc">Tahun Terbaru</option>
                                </select>
                                <svg class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Chip filter aktif -->
                    <div x-show="activeChips.length > 0" x-cloak class="mb-5 flex flex-wrap items-center gap-2">
                        <template x-for="chip in activeChips" :key="chip.key">
                            <button type="button" @click="chip.clear()"
                                    class="inline-flex items-center gap-1.5 pl-3 pr-2 py-1 rounded-full bg-blue-50 border border-blue-200 text-[11px] font-semibold text-[#1E3A5F] hover:bg-blue-100 transition cursor-pointer">
                                <span x-text="chip.label"></span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </template>
                        <button type="button" @click="resetFilters()"
                                class="text-[11px] font-semibold text-slate-500 hover:text-[#2563EB] underline-offset-2 hover:underline cursor-pointer">
                            Hapus semua
                        </button>
                    </div>

                    <!-- Empty State -->
                    <div x-show="filteredBooks.length === 0" x-cloak
                         class="bg-white rounded-3xl border border-slate-200/90 px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-blue-50 text-[#2563EB] flex items-center justify-center">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM13.5 10.5h-6" />
                            </svg>
                        </div>
                        <p class="mt-4 text-base font-bold text-slate-800">Buku tidak ditemukan</p>
                        <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain atau atur ulang kategori dan filter.</p>
                        <button type="button" @click="resetFilters()"
                                class="mt-5 px-5 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition cursor-pointer">
                            Reset Semua Filter
                        </button>
                    </div>

                    <!-- Grid Kartu Buku dengan Animasi Hover Cover -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                        <template x-for="book in filteredBooks" :key="book.id">
                            <a :href="bookUrl(book)"
                               class="group relative flex flex-col rounded-3xl bg-white border border-slate-200/90 p-3 sm:p-4 hover:border-blue-300/90 hover:shadow-[0_18px_38px_rgba(15,23,42,0.10)] transition-all duration-300">

                                <!-- Area Cover dengan Animasi 3D Lift + Glossy Shine -->
                                <div class="relative rounded-2xl overflow-hidden pt-6 pb-4 px-4 flex justify-center items-end bg-gradient-to-b from-slate-50 to-slate-100/90 border border-slate-100 group-hover:from-blue-50/60 group-hover:to-slate-100 transition-colors duration-300">
                                    <!-- Badge Populer -->
                                    <span x-show="book.is_popular" x-cloak
                                          class="absolute top-2.5 left-2.5 z-20 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-white/95 backdrop-blur-sm border border-slate-200/80 text-[10px] font-bold text-emerald-700 shadow-sm">
                                        <svg class="w-3 h-3 text-amber-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 2.5l2.9 6.2 6.6.6-5 4.5 1.5 6.6L12 17l-6 3.4 1.5-6.6-5-4.5 6.6-.6z"/>
                                        </svg>
                                        Populer
                                    </span>

                                    <!-- Badge Format -->
                                    <span class="absolute top-2.5 right-2.5 z-20 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide shadow-sm"
                                          :class="formatChip(book)"
                                          x-text="formatLabel(book)"></span>

                                    <!-- Wrapper Cover Buku (Animasi Lift, Scale, Tilt) -->
                                    <div class="relative w-[76%] aspect-[3/4] rounded-lg overflow-hidden bg-slate-200 shadow-[0_10px_22px_rgba(15,23,42,0.18)] group-hover:-translate-y-2.5 group-hover:-rotate-2 group-hover:scale-[1.06] group-hover:shadow-[0_22px_36px_rgba(15,23,42,0.28)] transition-all duration-500 ease-out">
                                        <img :src="book.cover_url"
                                             :alt="book.title"
                                             loading="lazy"
                                             onerror="this.src='https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">

                                        <!-- Efek Punggung Buku (Spine) -->
                                        <div class="pointer-events-none absolute inset-y-0 left-0 w-2.5 bg-gradient-to-r from-black/25 via-white/10 to-transparent"></div>

                                        <!-- Efek Kilau Cahaya (Shine Sweep) saat Hover -->
                                        <div class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out bg-gradient-to-r from-transparent via-white/35 to-transparent skew-x-[-20deg]"></div>

                                        <!-- Label Quick Preview saat Hover -->
                                        <div class="pointer-events-none absolute inset-x-0 bottom-0 p-2 bg-gradient-to-t from-slate-900/80 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300 flex justify-center">
                                            <span class="text-[10px] font-semibold text-white tracking-wide">Lihat Detail &rarr;</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Info Buku -->
                                <div class="flex flex-col flex-1 pt-3.5 px-0.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span x-show="book.shelf_code && book.shelf_code !== '-'"
                                              class="px-2 py-0.5 rounded-md text-[10px] font-semibold text-[#1E3A5F] bg-blue-50 border border-blue-200/70"
                                              x-text="'Rak ' + book.shelf_code"></span>
                                        <span class="text-[10px] font-medium text-slate-400 truncate" x-text="book.category"></span>
                                    </div>

                                    <h3 class="mt-2 text-[13px] sm:text-[15px] font-bold text-slate-900 group-hover:text-[#2563EB] transition line-clamp-2 leading-snug min-h-[2.5em]"
                                        x-text="book.title"></h3>

                                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500 truncate" x-text="book.author"></p>

                                    <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-slate-100">
                                        <span class="flex items-center gap-1.5 text-[11px] font-semibold" :class="statusClass(book)">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            <span x-text="statusLabel(book)"></span>
                                        </span>
                                        <span class="w-7 h-7 rounded-full bg-slate-100 group-hover:bg-[#1E3A5F] text-slate-500 group-hover:text-white flex items-center justify-center transition-all duration-300 group-hover:translate-x-0.5 shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function catalogEcommerceApp() {
        const initial = @json($initialFilters ?? []);
        return {
            mobileFilterOpen: false,
            searchQuery: initial.q || '',
            selectedCategory: initial.category || 'all',
            selectedLevel: initial.level || 'all',
            filterFormat: initial.format || 'all',
            onlyAvailable: false,
            sortBy: 'popular',
            books: @json($books ?? []),

            levels: ['all', 'SD/MI', 'SMP/MTs', 'SMA/SMK', 'Umum'],
            formats: [
                { value: 'all',     label: 'Semua',   hint: 'Menampilkan buku cetak dan digital' },
                { value: 'cetak',   label: 'Cetak',   hint: 'Buku fisik di rak perpustakaan' },
                { value: 'digital', label: 'Digital', hint: 'Format digital (sesuai data buku)' },
            ],

            isDigital(book) {
                return ['pdf', 'audio', 'campuran'].includes(book.format);
            },

            get categoryList() {
                const counts = {};
                this.books.forEach(b => {
                    counts[b.category] = (counts[b.category] || 0) + 1;
                });
                return Object.keys(counts).map(name => ({ name, count: counts[name] }));
            },

            get hasActiveFilters() {
                return this.searchQuery.trim() !== '' ||
                    this.selectedCategory !== 'all' ||
                    this.filterFormat !== 'all' ||
                    this.onlyAvailable;
            },

            get activeChips() {
                const chips = [];
                if (this.searchQuery.trim()) chips.push({ key: 'q', label: '"' + this.searchQuery.trim() + '"', clear: () => this.searchQuery = '' });
                if (this.selectedCategory !== 'all') chips.push({ key: 'cat', label: this.selectedCategory, clear: () => this.selectedCategory = 'all' });
                if (this.filterFormat !== 'all') chips.push({ key: 'fmt', label: this.filterFormat === 'cetak' ? 'Buku Cetak' : 'Digital', clear: () => this.filterFormat = 'all' });
                if (this.onlyAvailable) chips.push({ key: 'avail', label: 'Tersedia', clear: () => this.onlyAvailable = false });
                return chips;
            },

            get activeFilterCount() {
                return this.activeChips.length;
            },

            get filteredBooks() {
                const list = this.books.filter(book => {
                    const q = this.searchQuery.toLowerCase().trim();
                    const matchQuery = !q ||
                        book.title.toLowerCase().includes(q) ||
                        book.author.toLowerCase().includes(q) ||
                        (book.isbn && book.isbn.toLowerCase().includes(q)) ||
                        book.category.toLowerCase().includes(q) ||
                        (book.shelf_code && book.shelf_code.toLowerCase().includes(q));

                    const matchCategory = this.selectedCategory === 'all' || book.category === this.selectedCategory;

                    const matchFormat = this.filterFormat === 'all' ||
                        (this.filterFormat === 'cetak' && (book.format === 'cetak' || book.format === 'campuran')) ||
                        (this.filterFormat === 'digital' && this.isDigital(book));

                    const matchAvailable = !this.onlyAvailable || book.available_copies > 0 || this.isDigital(book);

                    return matchQuery && matchCategory && matchFormat && matchAvailable;
                });

                return [...list].sort((a, b) => {
                    if (this.sortBy === 'title_asc') return a.title.localeCompare(b.title);
                    if (this.sortBy === 'stock_desc') return (b.available_copies || 0) - (a.available_copies || 0);
                    if (this.sortBy === 'year_desc') return (b.year || 0) - (a.year || 0);
                    return (b.is_popular ? 1 : 0) - (a.is_popular ? 1 : 0);
                });
            },

            formatLabel(book) {
                if (book.format === 'cetak') return book.is_reference ? 'Referensi' : 'Cetak';
                if (book.format === 'campuran') return 'PDF • Audio';
                return (book.format || 'Digital').toUpperCase();
            },

            formatChip(book) {
                if (book.format === 'cetak') return book.is_reference ? 'bg-emerald-700 text-white' : 'bg-[#1E3A5F] text-white';
                return 'bg-amber-100 text-amber-900 border border-amber-200';
            },

            statusLabel(book) {
                if (book.format === 'cetak' && book.is_reference) return 'Baca di tempat';
                if (book.format !== 'cetak') return 'Lihat detail';
                if (!book.total_copies || book.total_copies <= 0) return 'Tidak ada eksemplar';
                return book.available_copies > 0 ? 'Tersedia ' + book.available_copies : 'Dipinjam (' + book.total_copies + ')';
            },

            statusClass(book) {
                if (book.format === 'cetak' && book.is_reference) return 'text-emerald-600';
                if (book.format !== 'cetak') return 'text-[#2563EB]';
                return book.available_copies > 0 ? 'text-emerald-600' : 'text-slate-400';
            },

            resetFilters() {
                this.searchQuery = '';
                this.selectedCategory = 'all';
                this.filterFormat = 'all';
                this.onlyAvailable = false;
            },

            bookUrl(book) {
                const key = book.slug || book.id;
                return "{{ url('/katalog') }}/" + key;
            }
        }
    }
</script>
@endpush