@php
    $conditionStyles = [
        'baik' => 'bg-[#E7F5F0] text-[#23866F]',
        'rusak' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
    ];
    $locationStyles = [
        'di_rak' => 'bg-[#E7F5F0] text-[#23866F]',
        'dipinjam' => 'bg-[#E8EEFB] text-[#2f5fb3]',
        'ditahan' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'perbaikan' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
        'usulan_hapus' => 'bg-gray-100 text-gray-600',
        'dihapus' => 'bg-gray-100 text-gray-600',
    ];
    $copyRows = $copies->map(function ($copy) use ($book, $conditionStyles, $locationStyles) {
        $isBorrowed = $copy->location === \App\Enums\CopyLocation::Dipinjam;
        $condVal = $copy->condition?->value;
        $locVal = $copy->location?->value;
        $shelfCode = $copy->shelf?->code ?: ($book->shelf?->code ?: '-');

        return [
            'id' => $copy->id,
            'inventory_number' => $copy->inventory_number ?: '-',
            'barcode' => $copy->barcode ?: '-',
            'qr_token' => $copy->qr_token ?: '',
            'shelf_code' => $shelfCode,
            'condition_label' => $copy->condition?->label() ?? '-',
            'condition_class' => $conditionStyles[$condVal] ?? 'bg-gray-100 text-gray-600',
            'location_label' => $copy->location?->label() ?? '-',
            'location_class' => $locationStyles[$locVal] ?? 'bg-gray-100 text-gray-600',
            'is_borrowed' => $isBorrowed,
            'edit_url' => route('book-copies.edit', $copy),
            'delete_url' => route('book-copies.destroy', $copy),
            'search' => mb_strtolower(implode(' ', array_filter([
                $copy->inventory_number,
                $copy->barcode,
                $copy->qr_token,
                $shelfCode,
                $copy->condition?->label(),
                $copy->location?->label(),
            ]))),
        ];
    })->values()->all();
    $meta = [
        ['Penulis', $book->author ?: '-'],
        ['Penerbit', $book->publisher?->name ?: '-'],
        ['Kota Terbit', $book->place_of_publication ?: '-'],
        ['Tahun Terbit', $book->year ?: '-'],
        ['Edisi', $book->edition ?: '-'],
        ['ISBN', $book->isbn ?: '-'],
        ['Bahasa', $book->language ?: '-'],
        ['Halaman', $book->pages ?: '-'],
        ['Tingkat / Kelas', $book->grade_level ?: '-'],
        ['Kategori', $book->category?->name ?: '-'],
        ['Rak Utama', $book->shelf?->code ?: '-'],
        ['Kode Klasifikasi', $book->classification_code ?: '-'],
        ['Subjek', $book->subject ?: '-'],
        ['Sumber Koleksi', $book->source?->label() ?? '-'],
        ['Format', $book->format?->label() ?? '-'],
        ['Harga Satuan', $book->price !== null ? 'Rp '.number_format((float) $book->price, 0, ',', '.') : '-'],
    ];
@endphp

<x-app-layout>
    <x-slot name="title">{{ $book->title }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.4/dist/jspdf.plugin.autotable.min.js"></script>
        <!-- Breadcrumb & Header Aksi -->
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">
                    <a href="{{ route('books.index') }}" class="hover:text-[#C9402F] hover:underline">Buku</a>
                    <span class="mx-1">/</span>
                    <span class="text-[#0f0f0f] font-medium">Detail Koleksi</span>
                </p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Detail Buku</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('books.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] bg-white px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f5f5f5] transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728] transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit Buku
                </a>
            </div>
        </div>

        <div class="max-w-7xl space-y-5">
            <!-- 1. HERO OVERVIEW CARD: COVER + JUDUL + RINGKASAN STOK -->
            <div class="rounded-2xl border border-[#e5e5e5] bg-white p-5 sm:p-6 shadow-sm">
                <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">
                    <!-- Cover Buku -->
                    <div class="shrink-0">
                        <div class="relative aspect-[2/3] w-40 sm:w-44 overflow-hidden rounded-xl border border-[#e5e5e5] bg-[#f7f7f7] shadow-[0_10px_28px_rgba(15,23,42,0.12)]">
                            @if ($book->cover_url)
                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-[#fdf2f1] to-[#f7f7f7] text-[#C9402F]">
                                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    <span class="px-4 text-center text-[10px] font-medium text-[#909090]">Sampul belum tersedia</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Info Utama & Statistik -->
                    <div class="flex-1 w-full text-center md:text-left">
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-1.5 mb-2.5">
                            <span class="rounded-full bg-[#fdf2f1] border border-[#f3c9c2] px-2.5 py-0.5 text-[11px] font-semibold text-[#C9402F]">
                                {{ $book->format?->label() ?? 'Cetak' }}
                            </span>
                            @if ($book->category)
                                <span class="rounded-full bg-[#f4f4f5] px-2.5 py-0.5 text-[11px] font-medium text-[#404040]">
                                    {{ $book->category->name }}
                                </span>
                            @endif
                            @if ($book->grade_level)
                                <span class="rounded-full bg-[#eef4ff] px-2.5 py-0.5 text-[11px] font-medium text-[#3056a0]">
                                    {{ $book->grade_level }}
                                </span>
                            @endif
                            @if ($book->is_reference)
                                <span class="rounded-full bg-[#FEF3D6] px-2.5 py-0.5 text-[11px] font-semibold text-[#8a5a10]">
                                    Koleksi Referensi
                                </span>
                            @endif
                        </div>

                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#0f0f0f] tracking-tight leading-snug">
                            {{ $book->title }}
                            @if ($book->edition)
                                <span class="text-[14px] font-semibold text-[#606060]">({{ $book->edition }})</span>
                            @endif
                        </h2>

                        <p class="mt-1 text-[13px] text-[#606060]">
                            <span class="font-medium text-[#0f0f0f]">{{ $book->author ?: 'Tanpa penulis' }}</span>
                            @if ($book->publisher) &middot; {{ $book->publisher->name }} @endif
                            @if ($book->year) &middot; {{ $book->year }} @endif
                        </p>

                        @if ($book->description)
                            <p class="mt-3 text-[12px] leading-relaxed text-[#505050] line-clamp-3 max-w-3xl mx-auto md:mx-0">
                                {{ $book->description }}
                            </p>
                        @endif

                        <!-- 4 Statistik Mini -->
                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3 text-left">
                            <div class="rounded-xl border border-[#efefef] bg-[#fafafa] px-3.5 py-2.5">
                                <div class="text-[10px] font-medium uppercase tracking-wide text-[#707070]">Total Eksemplar</div>
                                <div class="mt-1 text-[20px] font-bold leading-none text-[#0f0f0f] tabular-nums">{{ $stats['total'] }}</div>
                            </div>
                            <div class="rounded-xl border border-[#d6efe6] bg-[#f4fbf8] px-3.5 py-2.5">
                                <div class="text-[10px] font-medium uppercase tracking-wide text-[#23866F]">Tersedia di Rak</div>
                                <div class="mt-1 text-[20px] font-bold leading-none text-[#23866F] tabular-nums">{{ $stats['available'] }}</div>
                            </div>
                            <div class="rounded-xl border border-[#dce6fa] bg-[#f5f8ff] px-3.5 py-2.5">
                                <div class="text-[10px] font-medium uppercase tracking-wide text-[#2f5fb3]">Sedang Dipinjam</div>
                                <div class="mt-1 text-[20px] font-bold leading-none text-[#2f5fb3] tabular-nums">{{ $stats['borrowed'] }}</div>
                            </div>
                            <div class="rounded-xl border border-[#f5d5cf] bg-[#fdf5f4] px-3.5 py-2.5">
                                <div class="text-[10px] font-medium uppercase tracking-wide text-[#c0392b]">Kondisi Rusak</div>
                                <div class="mt-1 text-[20px] font-bold leading-none text-[#c0392b] tabular-nums">{{ $stats['damaged'] }}</div>
                            </div>
                        </div>

                        <!-- Info Singkat Bawah -->
                        <div class="mt-4 flex flex-wrap items-center justify-center md:justify-start gap-x-5 gap-y-2 text-[11px] text-[#606060] pt-3 border-t border-[#efefef]">
                            <span>ISBN: <strong class="font-mono text-[#0f0f0f]">{{ $book->isbn ?: '-' }}</strong></span>
                            <span>Rak Utama: <strong class="text-[#0f0f0f]">{{ $book->shelf?->code ?: '-' }}</strong></span>
                            @if ($book->file_url)
                                <a href="{{ $book->file_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-semibold text-[#C9402F] hover:underline">
                                    Buka Berkas Digital &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. INFORMASI BIBLIOGRAFI -->
            <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm">
                <div class="border-b border-[#e5e5e5] px-5 py-3.5">
                    <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Informasi Bibliografi &amp; Klasifikasi</h2>
                    <p class="text-[12px] text-[#606060]">Detail penerbitan, pengatalogan, dan sumber koleksi.</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-[#efefef]">
                    @foreach ($meta as [$label, $value])
                        <div class="bg-white px-4 py-3">
                            <div class="text-[10px] font-medium uppercase tracking-wide text-[#909090]">{{ $label }}</div>
                            <div class="mt-0.5 text-[12px] font-medium text-[#0f0f0f] break-words">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. DAFTAR EKSEMPLAR (DATATABLE + PAGINATION 10 + MULTI DELETE) -->
            <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm"
                 x-data="bookCopiesPanel({ rows: @js($copyRows), bookTitle: @js($book->title) })"
                 @keydown.escape.window="addCopiesOpen = false; deleteCopyOpen = false; bulkDeleteOpen = false; printModalOpen = false">

                <!-- Header & Toolbar -->
                <div class="flex flex-col gap-3 border-b border-[#e5e5e5] px-5 py-3.5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Eksemplar</h2>
                        <p class="text-[12px] text-[#606060]">
                            <span x-text="totalFiltered"></span> unit fisik ditampilkan
                            <span x-show="selectedIds.length > 0" x-cloak class="font-semibold text-[#C9402F]">
                                &middot; <span x-text="selectedIds.length"></span> dipilih
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                x-show="selectedIds.length > 0"
                                x-cloak
                                @click="bulkDeleteOpen = true"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-3 py-1.5 text-[11px] font-semibold text-[#c0392b] hover:bg-[#fbe4e0] transition cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                            Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                        </button>

                        <input type="text"
                               x-model.debounce.150ms="search"
                               @input="page = 1"
                               placeholder="Cari inventaris, barcode, QR, rak..."
                               class="w-full sm:w-56 rounded-lg border border-[#d8d8d8] bg-[#fafafa] px-3 py-1.5 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#E8604F]">

                        <select x-model.number="perPage" @change="page = 1" aria-label="Jumlah baris per halaman"
                                class="rounded-lg border border-[#d8d8d8] bg-white px-2.5 py-1.5 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <option value="10">10 / hal</option>
                            <option value="25">25 / hal</option>
                            <option value="50">50 / hal</option>
                            <option value="100">100 / hal</option>
                        </select>

                        <button type="button"
                                x-show="rows.length > 0"
                                @click="openPrintModal()"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#d8d8d8] bg-white px-3 py-1.5 text-[11px] font-semibold text-[#0f0f0f] hover:bg-[#f5f5f5] transition cursor-pointer">
                            <svg class="h-3.5 w-3.5 text-[#606060]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                            <span x-text="selectedIds.length > 0 ? 'Cetak Label (' + selectedIds.length + ')' : 'Cetak QR & Barcode'"></span>
                        </button>

                        <button type="button"
                                @click="addCopiesOpen = true"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#C9402F] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#b73728] transition cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Tambah Eksemplar
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[11px] text-[#606060]">
                                <th class="w-10 px-4 py-2.5">
                                    <input type="checkbox"
                                           :checked="allPageSelected"
                                           :disabled="deletableOnPage.length === 0"
                                           @change="togglePageAll($event.target.checked)"
                                           aria-label="Pilih semua di halaman ini"
                                           class="rounded border-[#d8d8d8] text-[#C9402F] focus:ring-[#C9402F] disabled:opacity-40 cursor-pointer">
                                </th>
                                <th class="px-4 py-2.5 font-medium">
                                    <button type="button" @click="sort('inventory_number')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                        Inventaris <span class="text-[9px] text-[#909090]" x-text="sortMark('inventory_number')"></span>
                                    </button>
                                </th>
                                <th class="px-4 py-2.5 font-medium">Barcode / QR</th>
                                <th class="px-4 py-2.5 font-medium">
                                    <button type="button" @click="sort('shelf_code')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                        Rak <span class="text-[9px] text-[#909090]" x-text="sortMark('shelf_code')"></span>
                                    </button>
                                </th>
                                <th class="px-4 py-2.5 font-medium">
                                    <button type="button" @click="sort('condition_label')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                        Kondisi <span class="text-[9px] text-[#909090]" x-text="sortMark('condition_label')"></span>
                                    </button>
                                </th>
                                <th class="px-4 py-2.5 font-medium">
                                    <button type="button" @click="sort('location_label')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f] cursor-pointer">
                                        Lokasi <span class="text-[9px] text-[#909090]" x-text="sortMark('location_label')"></span>
                                    </button>
                                </th>
                                <th class="px-4 py-2.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            <template x-for="row in paged" :key="row.id">
                                <tr class="hover:bg-[#fafafa]" :class="selectedIds.includes(row.id) ? 'bg-[#fdf2f1]/60' : ''">
                                    <td class="px-4 py-2.5">
                                        <input type="checkbox"
                                               :value="row.id"
                                               x-model="selectedIds"
                                               :disabled="row.is_borrowed"
                                               :title="row.is_borrowed ? 'Sedang dipinjam' : 'Pilih eksemplar'"
                                               class="rounded border-[#d8d8d8] text-[#C9402F] focus:ring-[#C9402F] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] font-semibold text-[#0f0f0f]" x-text="row.inventory_number"></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] text-[#606060]">
                                        <div x-text="row.barcode"></div>
                                        <div x-show="row.qr_token" class="text-[10px] text-[#909090]" x-text="'QR: ' + row.qr_token"></div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="row.shelf_code"></td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.condition_class" x-text="row.condition_label"></span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="row.location_class" x-text="row.location_label"></span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a :href="row.edit_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] transition">
                                                Edit
                                            </a>
                                            <button type="button"
                                                    :disabled="row.is_borrowed"
                                                    :title="row.is_borrowed ? 'Eksemplar sedang dipinjam dan tidak dapat dihapus' : 'Hapus eksemplar'"
                                                    @click="!row.is_borrowed && openDeleteCopy(row.delete_url, row.inventory_number + (row.barcode !== '-' ? ' (' + row.barcode + ')' : ''))"
                                                    :class="row.is_borrowed ? 'opacity-40 cursor-not-allowed' : 'hover:bg-[#fbe4e0] cursor-pointer'"
                                                    class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1 text-[11px] font-medium text-[#c0392b] transition">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="totalFiltered === 0">
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="rows.length === 0 ? 'Belum ada eksemplar' : 'Eksemplar tidak ditemukan'"></div>
                                    <div class="mt-1 text-[12px] text-[#606060]" x-text="rows.length === 0 ? 'Klik &quot;Tambah Eksemplar&quot; untuk membuat unit fisik otomatis.' : 'Coba kata kunci pencarian lain.'"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Bar -->
                <div x-show="totalFiltered > 0" class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[11px] text-[#606060]">
                        Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> eksemplar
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

                <!-- Modal Tambah Eksemplar Otomatis -->
                <div x-show="addCopiesOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/45" @click="addCopiesOpen = false"></div>
                    <div class="relative w-full max-w-md rounded-2xl bg-white shadow-xl border border-[#e5e5e5] overflow-hidden">
                        <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-5 py-3.5">
                            <div>
                                <h3 class="text-[14px] font-bold text-[#0f0f0f]">Tambah Eksemplar Otomatis</h3>
                                <p class="text-[11px] text-[#606060]">Buat 1 atau banyak eksemplar sekaligus untuk buku ini.</p>
                            </div>
                            <button type="button" @click="addCopiesOpen = false" aria-label="Tutup" class="rounded-lg p-1.5 text-[#606060] hover:bg-[#f2f2f2] cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('books.copies.bulk-store', $book) }}" class="p-5 space-y-4">
                            @csrf
                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="bulk_quantity">Jumlah Eksemplar <span class="text-[#c0392b]">*</span></label>
                                <input id="bulk_quantity" name="quantity" type="number" min="1" max="500" value="1"
                                       class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                                <p class="mt-1 text-[10px] text-[#808080]">Masukkan angka (1 – 500), misal 100 untuk 100 eksemplar.</p>
                            </div>

                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="bulk_shelf_id">Rak Penyimpanan</label>
                                <select id="bulk_shelf_id" name="shelf_id"
                                        class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                    <option value="">-- Sesuai Rak Buku ({{ $book->shelf?->code ?: 'Belum ditentukan' }}) --</option>
                                    @foreach ($shelves as $shelf)
                                        <option value="{{ $shelf->id }}" @selected($book->shelf_id === $shelf->id)>{{ $shelf->code }}{{ $shelf->name ? ' — '.$shelf->name : '' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="bulk_condition">Kondisi Awal</label>
                                <select id="bulk_condition" name="condition"
                                        class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                    @foreach ($conditions as $cond)
                                        <option value="{{ $cond->value }}" @selected($cond === \App\Enums\CopyCondition::Baik)>{{ $cond->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="rounded-xl bg-[#fafafa] border border-[#efefef] p-3 text-[11px] text-[#606060]">
                                Nomor inventaris (<span class="font-mono">INV-...</span>), barcode (<span class="font-mono">BK-...</span>), dan QR code akan dibuat otomatis oleh sistem dengan status <strong>Di Rak</strong>.
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#efefef]">
                                <button type="button" @click="addCopiesOpen = false" class="rounded-lg border border-[#d3d3d3] px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                                <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Buat Eksemplar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal Konfirmasi Hapus Eksemplar -->
                <div x-show="deleteCopyOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/45" @click="deleteCopyOpen = false"></div>
                    <div class="relative w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-[#e5e5e5]">
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus eksemplar buku?</h3>
                        <p class="mt-1.5 text-[12px] text-[#606060]">
                            Eksemplar <span class="font-mono font-semibold text-[#0f0f0f]" x-text="deleteCopyName"></span> akan dihapus.
                        </p>
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="button" @click="deleteCopyOpen = false" class="rounded-lg border border-[#d3d3d3] px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                            <form :action="deleteCopyAction" method="POST">
                                @csrf @method('DELETE')
                                <input type="hidden" name="redirect_to" value="book">
                                <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Konfirmasi Hapus Multiple Eksemplar -->
                <div x-show="bulkDeleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/45" @click="bulkDeleteOpen = false"></div>
                    <div class="relative w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-[#e5e5e5]">
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus <span x-text="selectedIds.length"></span> eksemplar terpilih?</h3>
                        <p class="mt-1.5 text-[12px] text-[#606060]">
                            Eksemplar yang dipilih akan dihapus permanen. Eksemplar yang memiliki riwayat peminjaman akan otomatis dilewati.
                        </p>
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="button" @click="bulkDeleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                            <form method="POST" action="{{ route('books.copies.bulk-destroy', $book) }}">
                                @csrf @method('DELETE')
                                <template x-for="id in selectedIds" :key="id">
                                    <input type="hidden" name="copy_ids[]" :value="id">
                                </template>
                                <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Ya, Hapus Semua</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Preview Cetak QR Code & Barcode (A4) -->
                <div x-show="printModalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/50" @click="printModalOpen = false"></div>
                    <div class="relative w-full max-w-5xl rounded-2xl bg-white shadow-xl border border-[#e5e5e5] overflow-hidden flex flex-col max-h-[92vh]">
                        <!-- Header Modal -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e5e5] px-5 py-3.5 shrink-0">
                            <div>
                                <h3 class="text-[14px] font-bold text-[#0f0f0f]">Preview Cetak Label QR Code &amp; Barcode (A4)</h3>
                                <p class="text-[11px] text-[#606060]">Menampilkan <span class="font-semibold text-[#0f0f0f]" x-text="printRows.length"></span> label dalam ukuran kertas A4 (210 &times; 297 mm).</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <select x-model="printScope" @change="renderCodes()" aria-label="Pilih cakupan cetak"
                                        class="rounded-lg border border-[#d8d8d8] bg-white px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f]">
                                    <option value="all">Semua Eksemplar (<span x-text="rows.length"></span>)</option>
                                    <option value="selected" :disabled="selectedIds.length === 0">Terpilih (<span x-text="selectedIds.length"></span>)</option>
                                </select>
                                <select x-model="printMode" @change="renderCodes()" aria-label="Pilih jenis kode"
                                        class="rounded-lg border border-[#d8d8d8] bg-white px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f]">
                                    <option value="both">QR Code + Barcode</option>
                                    <option value="qr">QR Code Saja</option>
                                    <option value="barcode">Barcode Saja</option>
                                </select>
                                <button type="button" @click="printA4()"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#C9402F] px-3.5 py-1.5 text-[11px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                                    Cetak A4
                                </button>
                                <button type="button" @click="printModalOpen = false" aria-label="Tutup" class="rounded-lg p-1.5 text-[#606060] hover:bg-[#f2f2f2] cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Area Preview Kertas A4 -->
                        <div x-ref="a4Preview" class="overflow-auto bg-slate-200/80 p-4 sm:p-6 flex-1">
                            <div x-ref="a4Sheet" class="mx-auto w-[210mm] min-h-[297mm] bg-white p-[10mm] shadow-lg">
                                <div class="label-grid grid grid-cols-3 gap-[4mm]">
                                    <template x-for="row in printRows" :key="row.id">
                                        <div class="label-card border border-dashed border-slate-300 rounded-md p-2.5 text-center flex flex-col items-center justify-between">
                                            <div class="w-full">
                                                <div class="label-title text-[10px] font-bold text-slate-900 leading-tight line-clamp-2" x-text="bookTitle"></div>
                                                <div class="label-meta text-[9px] text-slate-500 mt-0.5 mb-2" x-text="'Rak ' + row.shelf_code"></div>
                                            </div>
                                            <div class="label-codes flex flex-col items-center justify-center gap-1.5 my-1">
                                                <div x-show="printMode === 'both' || printMode === 'qr'"
                                                     :data-qr-value="row.qr_token || row.barcode || row.inventory_number"></div>
                                                <svg x-show="printMode === 'both' || printMode === 'barcode'"
                                                     :data-barcode-value="row.barcode !== '-' ? row.barcode : row.inventory_number"
                                                     class="max-w-full"></svg>
                                            </div>
                                            <div class="w-full mt-1">
                                                <div class="label-inv font-mono text-[9px] font-bold text-slate-900" x-text="row.inventory_number"></div>
                                                <div class="label-bc font-mono text-[8px] text-slate-500" x-show="row.barcode && row.barcode !== '-'" x-text="row.barcode"></div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. KARTU KENDALI BUKU (KELUAR-MASUK, PINJAM, KEMBALI) -->
            @php
                $bookIdentity = [
                    'title' => $book->title,
                    'slug' => $book->slug ?: 'buku',
                    'author' => $book->author ?: '-',
                    'publisher' => ($book->publisher?->name ?: '-').($book->year ? ' ('.$book->year.')' : ''),
                    'isbn' => $book->isbn ?: '-',
                    'category' => $book->category?->name ?: '-',
                    'shelf' => $book->shelf?->code ?: '-',
                    'copies_summary' => $stats['total'].' unit (Tersedia: '.$stats['available'].', Dipinjam: '.$stats['borrowed'].')',
                ];
            @endphp
            <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm"
                 x-data="bookControlCard(@js($controlEntries), @js($bookIdentity))">
                <div class="flex flex-col gap-3 border-b border-[#e5e5e5] px-5 py-3.5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Kartu Kendali Buku</h2>
                        <p class="text-[12px] text-[#606060]">Riwayat keluar-masuk, peminjaman, pengembalian, dan pergerakan eksemplar.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-lg border border-[#e5e5e5] bg-[#fafafa] p-0.5 text-[11px]">
                            <button type="button" @click="filterGroup = 'all'; page = 1"
                                    :class="filterGroup === 'all' ? 'bg-white text-[#0f0f0f] font-semibold shadow-2xs' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                    class="rounded-md px-2.5 py-1 transition cursor-pointer">
                                Semua (<span x-text="entries.length"></span>)
                            </button>
                            <button type="button" @click="filterGroup = 'masuk'; page = 1"
                                    :class="filterGroup === 'masuk' ? 'bg-white text-[#23866F] font-semibold shadow-2xs' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                    class="rounded-md px-2.5 py-1 transition cursor-pointer">
                                Masuk (<span x-text="countGroup('masuk')"></span>)
                            </button>
                            <button type="button" @click="filterGroup = 'pinjam'; page = 1"
                                    :class="filterGroup === 'pinjam' ? 'bg-white text-[#2f5fb3] font-semibold shadow-2xs' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                    class="rounded-md px-2.5 py-1 transition cursor-pointer">
                                Pinjam (<span x-text="countGroup('pinjam')"></span>)
                            </button>
                            <button type="button" @click="filterGroup = 'kembali'; page = 1"
                                    :class="filterGroup === 'kembali' ? 'bg-white text-[#1e7a3d] font-semibold shadow-2xs' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                    class="rounded-md px-2.5 py-1 transition cursor-pointer">
                                Kembali (<span x-text="countGroup('kembali')"></span>)
                            </button>
                            <button type="button" @click="filterGroup = 'lainnya'; page = 1"
                                    :class="filterGroup === 'lainnya' ? 'bg-white text-[#8a5a10] font-semibold shadow-2xs' : 'text-[#606060] hover:text-[#0f0f0f]'"
                                    class="rounded-md px-2.5 py-1 transition cursor-pointer">
                                Lainnya (<span x-text="countGroup('lainnya')"></span>)
                            </button>
                        </div>

                        <input type="text"
                               x-model.debounce.150ms="search"
                               @input="page = 1"
                               placeholder="Cari anggota, inventaris, petugas..."
                               class="w-full sm:w-52 rounded-lg border border-[#d8d8d8] bg-[#fafafa] px-3 py-1.5 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#E8604F]">

                        <button type="button"
                                @click="exportPdf()"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#C9402F] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#b73728] transition cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Export PDF
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[11px] text-[#606060]">
                                <th class="px-4 py-2.5 font-medium">Tanggal</th>
                                <th class="px-4 py-2.5 font-medium">Aktivitas</th>
                                <th class="px-4 py-2.5 font-medium">Eksemplar</th>
                                <th class="px-4 py-2.5 font-medium">Peminjam / Keterangan</th>
                                <th class="px-4 py-2.5 font-medium">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            <template x-for="entry in paged" :key="entry.id">
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">
                                        <div class="font-medium" x-text="entry.date_label"></div>
                                        <div x-show="entry.time_label" class="text-[10px] text-[#909090]" x-text="entry.time_label"></div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="entry.badge_class" x-text="entry.type_label"></span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] font-semibold text-[#0f0f0f]" x-text="entry.inventory_number"></td>
                                    <td class="px-4 py-2.5 text-[#505050]" x-text="entry.detail"></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]" x-text="entry.officer"></td>
                                </tr>
                            </template>
                            <tr x-show="totalFiltered === 0">
                                <td colspan="5" class="px-5 py-10 text-center text-[12px] text-[#606060]">
                                    Belum ada catatan pada kartu kendali untuk filter ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div x-show="totalFiltered > perPage" class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[11px] text-[#606060]">
                        Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> catatan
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

        <script>
            function bookControlCard(entries, bookInfo) {
                return {
                    entries: entries || [],
                    bookInfo: bookInfo || {},
                    filterGroup: 'all',
                    search: '',
                    page: 1,
                    perPage: 10,
                    countGroup(g) {
                        return this.entries.filter(e => e.group === g).length;
                    },
                    exportPdf() {
                        if (!window.jspdf || !window.jspdf.jsPDF) {
                            alert('Library PDF belum termuat. Silakan coba lagi.');
                            return;
                        }
                        const { jsPDF } = window.jspdf;
                        const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                        const pageWidth = doc.internal.pageSize.getWidth();
                        const b = this.bookInfo;

                        // Header judul
                        doc.setFillColor(201, 64, 47);
                        doc.rect(14, 12, pageWidth - 28, 12, 'F');
                        doc.setTextColor(255, 255, 255);
                        doc.setFont('helvetica', 'bold');
                        doc.setFontSize(12);
                        doc.text('KARTU KENDALI BUKU', 18, 19.5);
                        doc.setFont('helvetica', 'normal');
                        doc.setFontSize(8.5);
                        doc.text('Sistem Informasi Perpustakaan', pageWidth - 18, 19.5, { align: 'right' });

                        // Kotak identitas buku
                        doc.setDrawColor(220, 220, 220);
                        doc.setFillColor(250, 250, 250);
                        doc.rect(14, 26, pageWidth - 28, 28, 'FD');

                        doc.setTextColor(15, 15, 15);
                        doc.setFontSize(9);
                        const leftX = 18;
                        const rightX = pageWidth / 2 + 4;

                        doc.setFont('helvetica', 'bold');
                        doc.text('Judul:', leftX, 32);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.title || '-').slice(0, 48), leftX + 16, 32);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Penulis:', leftX, 38);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.author || '-').slice(0, 42), leftX + 16, 38);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Penerbit:', leftX, 44);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.publisher || '-').slice(0, 42), leftX + 16, 44);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Eksemplar:', leftX, 50);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.copies_summary || '-'), leftX + 19, 50);

                        doc.setFont('helvetica', 'bold');
                        doc.text('ISBN:', rightX, 32);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.isbn || '-'), rightX + 16, 32);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Kategori:', rightX, 38);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.category || '-').slice(0, 32), rightX + 16, 38);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Rak:', rightX, 44);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(b.shelf || '-'), rightX + 16, 44);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Dicetak:', rightX, 50);
                        doc.setFont('helvetica', 'normal');
                        doc.text(new Date().toLocaleString('id-ID'), rightX + 16, 50);

                        // Tabel Kartu Kendali
                        const rowsData = this.filtered.map((e, idx) => [
                            String(idx + 1),
                            e.date_label + (e.time_label ? '\n' + e.time_label : ''),
                            e.type_label,
                            e.inventory_number,
                            e.detail,
                            e.officer,
                        ]);

                        doc.autoTable({
                            startY: 58,
                            margin: { left: 14, right: 14 },
                            head: [['No', 'Tanggal', 'Aktivitas', 'Eksemplar', 'Peminjam / Keterangan', 'Petugas']],
                            body: rowsData.length ? rowsData : [['-', '-', '-', '-', 'Belum ada catatan pada kartu kendali.', '-']],
                            styles: { fontSize: 8, cellPadding: 2.5, textColor: [30, 30, 30] },
                            headStyles: { fillColor: [38, 59, 58], textColor: 255, fontStyle: 'bold' },
                            alternateRowStyles: { fillColor: [250, 250, 250] },
                            columnStyles: {
                                0: { cellWidth: 10, halign: 'center' },
                                1: { cellWidth: 26 },
                                2: { cellWidth: 24 },
                                3: { cellWidth: 28 },
                                5: { cellWidth: 26 },
                            },
                        });

                        doc.save('kartu-kendali-' + (b.slug || 'buku') + '.pdf');
                    },
                    get filtered() {
                        const q = this.search.trim().toLowerCase();
                        return this.entries.filter(e => {
                            const matchGroup = this.filterGroup === 'all' || e.group === this.filterGroup;
                            const matchSearch = !q || (e.search && e.search.includes(q));
                            return matchGroup && matchSearch;
                        });
                    },
                    get totalFiltered() { return this.filtered.length; },
                    get totalPages() { return Math.max(1, Math.ceil(this.totalFiltered / this.perPage)); },
                    get paged() {
                        if (this.page > this.totalPages) this.page = this.totalPages;
                        const start = (this.page - 1) * this.perPage;
                        return this.filtered.slice(start, start + this.perPage);
                    },
                    get rangeStart() { return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1; },
                    get rangeEnd() { return Math.min(this.page * this.perPage, this.totalFiltered); },
                    get visiblePages() {
                        const total = this.totalPages;
                        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
                        const start = Math.max(1, Math.min(this.page - 2, total - 4));
                        const end = Math.min(total, start + 4);
                        return Array.from({ length: end - start + 1 }, (_, i) => start + i);
                    }
                };
            }

            function bookCopiesPanel(config) {
                return {
                    rows: config.rows || [],
                    bookTitle: config.bookTitle || '',
                    search: '',
                    sortKey: 'inventory_number',
                    sortDir: 'asc',
                    page: 1,
                    perPage: 10,
                    selectedIds: [],
                    addCopiesOpen: false,
                    deleteCopyOpen: false,
                    deleteCopyAction: '',
                    deleteCopyName: '',
                    bulkDeleteOpen: false,
                    printModalOpen: false,
                    printScope: 'all',
                    printMode: 'both',
                    get printRows() {
                        if (this.printScope === 'selected' && this.selectedIds.length > 0) {
                            return this.rows.filter(r => this.selectedIds.includes(r.id));
                        }
                        return this.rows;
                    },
                    openPrintModal() {
                        this.printScope = this.selectedIds.length > 0 ? 'selected' : 'all';
                        this.printModalOpen = true;
                        this.$nextTick(() => this.renderCodes());
                    },
                    renderCodes() {
                        if (typeof window.qrcode === 'undefined' || typeof window.JsBarcode === 'undefined') {
                            setTimeout(() => this.renderCodes(), 100);
                            return;
                        }
                        this.$nextTick(() => {
                            const container = this.$refs.a4Preview;
                            if (!container) return;
                            container.querySelectorAll('[data-qr-value]').forEach(el => {
                                const val = el.dataset.qrValue || '';
                                if (!val) { el.innerHTML = ''; return; }
                                const qr = window.qrcode(0, 'M');
                                qr.addData(val);
                                qr.make();
                                el.innerHTML = qr.createSvgTag({ cellSize: 3, margin: 0 });
                                const svg = el.querySelector('svg');
                                if (svg) {
                                    svg.setAttribute('width', '64');
                                    svg.setAttribute('height', '64');
                                    svg.style.display = 'block';
                                }
                            });
                            container.querySelectorAll('svg[data-barcode-value]').forEach(svg => {
                                const val = svg.dataset.barcodeValue || '';
                                if (!val || val === '-') return;
                                try {
                                    window.JsBarcode(svg, val, {
                                        format: 'CODE128',
                                        width: 1.3,
                                        height: 30,
                                        displayValue: false,
                                        margin: 0
                                    });
                                } catch (e) {}
                            });
                        });
                    },
                    printA4() {
                        const sheet = this.$refs.a4Sheet;
                        if (!sheet) return;
                        const win = window.open('', '_blank', 'width=900,height=700');
                        if (!win) return;
                        const doc = win.document;
                        doc.open();
                        doc.write('<!DOCTYPE html>');
                        doc.close();
                        doc.title = 'Cetak Label';
                        const style = doc.createElement('style');
                        style.textContent = '@page{size:A4 portrait;margin:10mm;}*{box-sizing:border-box;}body{margin:0;font-family:ui-sans-serif,system-ui,sans-serif;color:#0f172a;}' +
                            '.label-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:4mm;}' +
                            '.label-card{border:1px dashed #cbd5e1;border-radius:6px;padding:6px 8px;text-align:center;break-inside:avoid;page-break-inside:avoid;}' +
                            '.label-title{font-size:10px;font-weight:700;line-height:1.25;margin-bottom:2px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;}' +
                            '.label-meta{font-size:9px;color:#475569;margin-bottom:6px;}' +
                            '.label-codes{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;}' +
                            '.label-inv{font-family:ui-monospace,monospace;font-size:9px;font-weight:700;margin-top:4px;}' +
                            '.label-bc{font-family:ui-monospace,monospace;font-size:8px;color:#475569;}';
                        doc.head.appendChild(style);
                        doc.body.innerHTML = sheet.innerHTML;
                        win.focus();
                        setTimeout(() => { win.print(); }, 250);
                    },
                    get filtered() {
                        const q = this.search.trim().toLowerCase();
                        const list = q ? this.rows.filter(r => r.search.includes(q)) : [...this.rows];
                        const k = this.sortKey;
                        const dir = this.sortDir === 'asc' ? 1 : -1;
                        return list.sort((a, b) => String(a[k] || '').localeCompare(String(b[k] || ''), 'id', { numeric: true }) * dir);
                    },
                    get totalFiltered() {
                        return this.filtered.length;
                    },
                    get totalPages() {
                        return Math.max(1, Math.ceil(this.totalFiltered / this.perPage));
                    },
                    get paged() {
                        if (this.page > this.totalPages) this.page = this.totalPages;
                        const start = (this.page - 1) * this.perPage;
                        return this.filtered.slice(start, start + this.perPage);
                    },
                    get rangeStart() {
                        return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1;
                    },
                    get rangeEnd() {
                        return Math.min(this.page * this.perPage, this.totalFiltered);
                    },
                    get visiblePages() {
                        const total = this.totalPages;
                        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
                        const start = Math.max(1, Math.min(this.page - 2, total - 4));
                        const end = Math.min(total, start + 4);
                        return Array.from({ length: end - start + 1 }, (_, i) => start + i);
                    },
                    get deletableOnPage() {
                        return this.paged.filter(r => !r.is_borrowed).map(r => r.id);
                    },
                    get allPageSelected() {
                        const ids = this.deletableOnPage;
                        return ids.length > 0 && ids.every(id => this.selectedIds.includes(id));
                    },
                    togglePageAll(checked) {
                        const pageIds = this.deletableOnPage;
                        if (checked) {
                            const merged = new Set([...this.selectedIds, ...pageIds]);
                            this.selectedIds = Array.from(merged);
                        } else {
                            this.selectedIds = this.selectedIds.filter(id => !pageIds.includes(id));
                        }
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
                        if (this.sortKey !== key) return '↕';
                        return this.sortDir === 'asc' ? '↑' : '↓';
                    },
                    openDeleteCopy(action, name) {
                        this.deleteCopyAction = action;
                        this.deleteCopyName = name;
                        this.deleteCopyOpen = true;
                    }
                };
            }
        </script>
    </x-app-shell>
</x-app-layout>
