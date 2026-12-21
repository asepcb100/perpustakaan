<!-- MODAL DETAIL BUKU (Gaya Halaman Detail SIBI) -->
<div x-show="selectedBook !== null" x-cloak
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4"
     @keydown.escape.window="selectedBook = null">

    <div x-show="selectedBook !== null"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         @click.away="selectedBook = null"
         class="bg-white rounded-2xl max-w-4xl w-full shadow-2xl border border-slate-200 overflow-hidden my-8">

        <template x-if="selectedBook">
            <div>
                <div class="px-6 py-3.5 bg-white border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span>Home</span>
                        <span>/</span>
                        <span>Katalog</span>
                        <span>/</span>
                        <span class="text-slate-700 font-medium truncate max-w-[200px] sm:max-w-xs" x-text="selectedBook.title"></span>
                    </div>
                    <button type="button" @click="selectedBook = null" aria-label="Tutup detail buku"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="bg-[#EBF4FB] p-6 sm:p-8 relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row gap-6 sm:gap-8 items-center sm:items-start relative z-10">
                        <div class="w-40 sm:w-44 aspect-[3/4] rounded-lg overflow-hidden shadow-lg bg-white shrink-0 border border-slate-200/80">
                            <img :src="selectedBook.cover_url"
                                 :alt="selectedBook.title"
                                 onerror="this.src='https://placehold.co/300x400/e2e8f0/475569?text=Sampul+Buku'"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 text-center sm:text-left">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-medium border border-emerald-600 text-emerald-700 bg-white/80 mb-3"
                                  x-text="selectedBook.format === 'cetak' ? 'Buku Cetak Perpustakaan' : (selectedBook.format === 'campuran' ? 'Buku Cetak & Digital SIBI' : 'Buku Digital PDF')">
                            </span>

                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug"
                                x-text="selectedBook.title + (selectedBook.edition ? ' (' + selectedBook.edition + ')' : '')"></h3>

                            <div class="mt-4 flex flex-wrap items-center justify-center sm:justify-start gap-3">
                                <template x-if="selectedBook.total_copies > 0">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800">
                                        <span class="w-2.5 h-2.5 rounded-full" :class="selectedBook.available_copies > 0 ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                                        <span x-text="selectedBook.available_copies > 0 ? 'Tersedia ' + selectedBook.available_copies + ' dari ' + selectedBook.total_copies + ' eksemplar di ' + selectedBook.shelf_code : 'Semua eksemplar sedang dipinjam'"></span>
                                    </div>
                                </template>

                                <template x-if="selectedBook.total_copies === 0">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-sibi-blue">
                                        <span>Koleksi Digital SIBI</span>
                                    </div>
                                </template>
                            </div>

                            <p class="mt-4 text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="selectedBook.description"></p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 max-h-[45vh] overflow-y-auto">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0">DETAIL BUKU</span>
                        <div class="h-px bg-slate-200 flex-1"></div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-5 text-xs">
                        <div>
                            <p class="font-bold text-slate-800 mb-1">Penerbit</p>
                            <p class="text-slate-600 leading-relaxed" x-text="selectedBook.publisher"></p>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 mb-1">ISBN</p>
                            <p class="text-slate-600 font-mono" x-text="selectedBook.isbn || '-'"></p>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 mb-1">Edisi</p>
                            <p class="text-slate-600" x-text="selectedBook.year + (selectedBook.edition ? ' (' + selectedBook.edition + ')' : '')"></p>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 mb-1">Penulis</p>
                            <p class="text-slate-600 leading-relaxed" x-text="selectedBook.author"></p>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 mb-1">Lokasi Rak</p>
                            <p class="text-sibi-link font-semibold" x-text="selectedBook.shelf_code"></p>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-text="selectedBook.level_badge"></p>
                        </div>
                    </div>

                    <div x-show="selectedBook.copies && selectedBook.copies.length > 0" class="mt-7 pt-5 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-bold text-slate-800">Daftar Eksemplar Fisik</span>
                            <span class="text-[11px] text-slate-400">Status ketersediaan di rak</span>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-slate-200">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">Kode Barcode</th>
                                        <th class="py-2 px-3">Rak</th>
                                        <th class="py-2 px-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="copy in selectedBook.copies" :key="copy.barcode">
                                        <tr>
                                            <td class="py-2 px-3 font-mono text-slate-800" x-text="copy.barcode"></td>
                                            <td class="py-2 px-3 text-slate-600" x-text="selectedBook.shelf_code"></td>
                                            <td class="py-2 px-3">
                                                <span x-show="copy.status === 'Tersedia'" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Tersedia</span>
                                                <span x-show="copy.status === 'Dipinjam'" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Dipinjam</span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
