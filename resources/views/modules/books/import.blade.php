@php
    $columnNotes = [
        'title' => 'Wajib. Judul buku.',
        'isbn' => 'Opsional. ISBN duplikat akan dilewati.',
        'author' => 'Nama penulis atau pengarang.',
        'publisher' => 'Nama penerbit. Dibuat otomatis jika belum ada.',
        'place_of_publication' => 'Kota atau tempat terbit.',
        'year' => 'Tahun terbit, contoh 2024.',
        'edition' => 'Edisi buku.',
        'subject' => 'Subjek atau tema buku.',
        'language' => 'Default Indonesia.',
        'pages' => 'Jumlah halaman.',
        'classification_code' => 'Kode klasifikasi, contoh F.',
        'source' => 'lokal atau sibi. Default lokal.',
        'format' => 'cetak, pdf, atau audio. Default cetak.',
        'grade_level' => 'Jenjang atau kelas, contoh Kelas 4.',
        'price' => 'Harga angka, contoh 75000 atau 75.000,00.',
        'is_reference' => 'ya atau tidak. Default tidak.',
        'category' => 'Nama kategori. Dibuat otomatis jika belum ada.',
        'shelf' => 'Kode rak, maksimal 30 karakter. Dibuat otomatis jika belum ada.',
        'copies_count' => 'Jumlah eksemplar yang dibuat otomatis (default 1). Barcode/QR/inventaris dibuat otomatis.',
        'description' => 'Deskripsi singkat buku.',
        'cover_url' => 'URL sampul, opsional.',
        'file_url' => 'URL file digital, opsional.',
    ];
    $requiredColumns = ['title'];
    $relationCount = count($preview['new_publishers'] ?? []) + count($preview['new_categories'] ?? []) + count($preview['new_shelves'] ?? []);
@endphp

<x-app-layout>
    <x-slot name="title">Import Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Katalog &amp; Koleksi</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Import Buku</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Unggah Excel/CSV, periksa preview, lalu impor hingga {{ $maxRows }} buku sekaligus.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('books.import.template') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    Template Excel
                </a>
                <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="max-w-7xl space-y-4">
            @if ($preview)
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <p class="text-[11px] font-medium text-[#606060]">Total baris</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#0f0f0f]">{{ $preview['total'] }}</p>
                    </div>
                    <div class="rounded-xl border border-[#cfe7d8] bg-[#f3faf6] p-4">
                        <p class="text-[11px] font-medium text-[#3d7a55]">Siap diimpor</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#1e7a3d]">{{ $preview['valid'] }}</p>
                    </div>
                    <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf6f4] p-4">
                        <p class="text-[11px] font-medium text-[#a7483a]">Perlu diperbaiki</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#c0392b]">{{ $preview['invalid'] }}</p>
                    </div>
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <p class="text-[11px] font-medium text-[#606060]">Relasi baru</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#0f0f0f]">{{ $relationCount }}</p>
                        <p class="mt-1 text-[10px] text-[#909090]">Penerbit, kategori, rak</p>
                    </div>
                </div>

                @if ($relationCount > 0)
                    <div class="rounded-xl border border-[#cfe7d8] bg-[#f3faf6] p-4">
                        <p class="text-[12px] font-semibold text-[#1e6b3a]">Relasi baru akan dibuat otomatis</p>
                        <div class="mt-2 grid gap-3 text-[11px] text-[#3d6b4e] sm:grid-cols-3">
                            @foreach (['Penerbit' => 'new_publishers', 'Kategori' => 'new_categories', 'Rak' => 'new_shelves'] as $label => $key)
                                <div>
                                    <p class="font-semibold text-[#1e6b3a]">{{ $label }} ({{ count($preview[$key]) }})</p>
                                    @if (count($preview[$key]) > 0)
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach (array_slice($preview[$key], 0, 10) as $name)
                                                <span class="rounded-md bg-white px-2 py-0.5 ring-1 ring-[#cfe7d8]">{{ $name }}</span>
                                            @endforeach
                                            @if (count($preview[$key]) > 10)
                                                <span class="rounded-md bg-white px-2 py-0.5 ring-1 ring-[#cfe7d8]">+{{ count($preview[$key]) - 10 }} lainnya</span>
                                            @endif
                                        </div>
                                    @else
                                        <p class="mt-1 text-[#6a8a76]">Tidak ada data baru.</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (count($preview['ignored']) > 0)
                    <div class="rounded-xl border border-[#F0D9A8] bg-[#FFFAED] px-4 py-3 text-[11px] text-[#8a5a10]">
                        Kolom tidak dikenal diabaikan: {{ implode(', ', $preview['ignored']) }}.
                    </div>
                @endif

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white"
                     x-data="importPreviewTable('{{ route('books.import.preview-data') }}')"
                     x-init="fetchRows()">
                    <div class="flex flex-col gap-3 border-b border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Preview Import</h3>
                            <p class="truncate text-[12px] text-[#606060]">{{ $stored['name'] }} &middot; {{ strtoupper($stored['extension']) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('books.import.cancel') }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Batal</button>
                            </form>
                            <form method="POST" action="{{ route('books.import.store') }}" @submit="startImport($event)">
                                @csrf
                                <button type="submit" @disabled($preview['valid'] === 0) class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728] disabled:cursor-not-allowed disabled:opacity-50">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    Impor {{ $preview['valid'] }} Buku
                                </button>
                            </form>
                        </div>
                    </div>

                    @if ($preview['invalid'] > 0)
                        <div class="border-b border-[#f3c9c2] bg-[#fdf6f4] px-4 py-2.5 text-[11px] text-[#a7483a]">
                            {{ $preview['invalid'] }} baris tidak valid akan dilewati. Perbaiki file jika ingin semua baris masuk, atau lanjutkan untuk mengimpor baris yang valid saja.
                        </div>
                    @endif

                    <div class="border-b border-[#efefef] px-4 py-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                                <div class="relative w-full sm:max-w-xs">
                                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#909090]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.6-5.4a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </span>
                                    <input type="text" x-model="q" @input.debounce.400ms="page=1; fetchRows()" placeholder="Cari judul, penulis, ISBN..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 pl-9 pr-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                </div>
                                <select x-model="status" @change="page=1; fetchRows()" class="rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                    <option value="all">Semua status</option>
                                    <option value="valid">Siap diimpor</option>
                                    <option value="invalid">Perlu diperbaiki</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-[#606060]">
                                <span>Tampil</span>
                                <select x-model.number="perPage" @change="page=1; fetchRows()" class="rounded-lg border border-[#d8d8d8] bg-white px-2 py-1.5 text-[11px] focus:border-[#E8604F] focus:outline-none">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="w-12 px-4 py-2.5 text-[11px] font-medium">Baris</th>
                                    <th class="min-w-[240px] px-4 py-2.5 text-[11px] font-medium">Judul</th>
                                    <th class="min-w-[150px] px-4 py-2.5 text-[11px] font-medium">Penerbit</th>
                                    <th class="min-w-[130px] px-4 py-2.5 text-[11px] font-medium">Kategori</th>
                                    <th class="min-w-[80px] px-4 py-2.5 text-[11px] font-medium">Rak</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-if="loading">
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center text-[12px] text-[#808080]">
                                            <span class="inline-flex items-center gap-2">
                                                <svg class="h-4 w-4 animate-spin text-[#C9402F]" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-20"></circle><path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path></svg>
                                                Memuat preview...
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!loading && rows.length === 0">
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center text-[12px] text-[#808080]">Tidak ada data yang cocok.</td>
                                    </tr>
                                </template>
                                <template x-for="row in rows" :key="row.line + '-' + row.title">
                                    <tr :class="row.valid ? 'align-top hover:bg-[#fafafa]' : 'align-top bg-[#fff8f6]'">
                                        <td class="px-4 py-2.5 font-mono text-[11px] text-[#909090]" x-text="row.line"></td>
                                        <td class="px-4 py-2.5">
                                            <div class="font-medium text-[#0f0f0f]" x-text="row.title"></div>
                                            <div class="mt-0.5 text-[11px] text-[#606060]">
                                                <span x-text="row.author"></span>
                                                <template x-if="row.isbn"><span> &middot; ISBN <span x-text="row.isbn"></span></span></template>
                                            </div>
                                            <template x-if="row.errors && row.errors.length">
                                                <ul class="mt-1 list-disc pl-4 text-[11px] text-[#c0392b]">
                                                    <template x-for="(err, i) in row.errors" :key="i">
                                                        <li x-text="err"></li>
                                                    </template>
                                                </ul>
                                            </template>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">
                                            <span x-text="row.publisher"></span>
                                            <template x-if="row.publisher_new"><span class="ml-1 rounded bg-[#e8f6f1] px-1.5 py-0.5 text-[9px] font-semibold text-[#1e7a3d]">BARU</span></template>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">
                                            <span x-text="row.category"></span>
                                            <template x-if="row.category_new"><span class="ml-1 rounded bg-[#e8f6f1] px-1.5 py-0.5 text-[9px] font-semibold text-[#1e7a3d]">BARU</span></template>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">
                                            <span x-text="row.shelf"></span>
                                            <template x-if="row.shelf_new"><span class="ml-1 rounded bg-[#e8f6f1] px-1.5 py-0.5 text-[9px] font-semibold text-[#1e7a3d]">BARU</span></template>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <span x-show="row.valid" class="rounded-md bg-[#e8f6f1] px-2 py-0.5 text-[10px] font-semibold text-[#1e7a3d]">Siap</span>
                                            <span x-show="!row.valid" class="rounded-md bg-[#fdf2f1] px-2 py-0.5 text-[10px] font-semibold text-[#c0392b]">Perlu diperbaiki</span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan <span class="font-medium text-[#0f0f0f]" x-text="meta.from || 0"></span>-<span class="font-medium text-[#0f0f0f]" x-text="meta.to || 0"></span> dari <span class="font-medium text-[#0f0f0f]" x-text="meta.filtered || 0"></span> baris
                        </p>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="prevPage()" :disabled="meta.page <= 1" class="rounded-lg border border-[#d8d8d8] px-2.5 py-1.5 text-[11px] font-medium text-[#444] hover:bg-[#f7f7f7] disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                            <span class="px-2 text-[11px] text-[#606060]">Hal. <span x-text="meta.page || 1"></span> / <span x-text="meta.last_page || 1"></span></span>
                            <button type="button" @click="nextPage()" :disabled="meta.page >= meta.last_page" class="rounded-lg border border-[#d8d8d8] px-2.5 py-1.5 text-[11px] font-medium text-[#444] hover:bg-[#f7f7f7] disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                        </div>
                    </div>

                    <div x-cloak x-show="importing" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#1a1412]/45 p-4" aria-modal="true" role="dialog">
                        <div class="w-full max-w-sm rounded-2xl border border-[#eadfd8] bg-white p-6 text-center shadow-2xl">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFF1EE] text-[#C9402F]">
                                <svg class="h-7 w-7 animate-bounce" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </div>
                            <h3 class="text-[15px] font-semibold text-[#1f1a18]">Mengimpor data buku</h3>
                            <p class="mt-1 text-[12px] text-[#7a716d]">Data sedang ditransfer ke sistem. Mohon tunggu sebentar...</p>
                            <div class="mt-5 h-2 w-full overflow-hidden rounded-full bg-[#f3ece9]">
                                <div class="h-full w-1/3 rounded-full bg-[#C9402F] animate-[importbar_1.1s_ease-in-out_infinite]"></div>
                            </div>
                            <p class="mt-3 text-[11px] text-[#9a8f8a]">Jangan tutup atau muat ulang halaman.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Unggah file import</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Gunakan template Excel agar header sesuai. Kolom <span class="font-medium">slug</span> tidak perlu diisi (dibuat otomatis).</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">Maks {{ $maxRows }} baris &middot; 10 MB</span>
                    </div>

                    <form method="POST" action="{{ route('books.import.preview') }}" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <label class="mb-1.5 block text-[12px] font-medium text-[#0f0f0f]" for="import-file">File Excel / CSV</label>
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-stretch">
                            <input id="import-file" name="file" type="file" accept=".xlsx,.csv,.txt" required class="block w-full min-w-0 rounded-lg border border-[#d8d8d8] bg-white px-3 py-2.5 text-[12px] text-[#606060] file:mr-3 file:rounded-md file:border-0 file:bg-[#FBEAE8] file:px-3 file:py-1.5 file:text-[11px] file:font-semibold file:text-[#C9402F] hover:file:bg-[#f7ddda] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-5 py-2.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Preview Import
                            </button>
                        </div>
                        @error('file')
                            <p class="mt-1.5 text-[11px] text-[#c0392b]">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-[11px] text-[#909090]">Format yang didukung: XLSX (disarankan) atau CSV/TXT. Template unduhan: Excel (.xlsx).</p>
                    </form>
                </div>

                <div class="rounded-xl border border-[#e5e5e5] bg-white">
                    <details class="group" @if ($errors->any()) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Panduan kolom</h3>
                                <p class="text-[12px] text-[#606060]">Minimal kolom Judul. Kolom lain opsional.</p>
                            </div>
                            <svg class="h-4 w-4 text-[#606060] transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </summary>
                        <div class="border-t border-[#e5e5e5] p-4">
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-[12px]">
                                    <thead class="bg-[#fafafa]">
                                        <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                            <th class="px-3 py-2 text-[11px] font-medium">Kolom template</th>
                                            <th class="px-3 py-2 text-[11px] font-medium">Wajib</th>
                                            <th class="px-3 py-2 text-[11px] font-medium">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#efefef]">
                                        @foreach ($columns as $key => $label)
                                            <tr>
                                                <td class="whitespace-nowrap px-3 py-2 font-mono text-[11px] text-[#0f0f0f]">{{ $label }}</td>
                                                <td class="px-3 py-2">
                                                    @if (in_array($key, $requiredColumns, true))
                                                        <span class="rounded bg-[#fdf2f1] px-1.5 py-0.5 text-[10px] font-semibold text-[#c0392b]">Wajib</span>
                                                    @else
                                                        <span class="text-[11px] text-[#909090]">Opsional</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2 text-[#606060]">{{ $columnNotes[$key] ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-3 text-[11px] text-[#909090]">Nilai Sumber: lokal/sibi. Format: cetak/pdf/audio. Referensi: ya/tidak. Penerbit, kategori, dan rak otomatis dibuat jika belum ada.</p>
                        </div>
                    </details>
                </div>
            @endif
        </div>
    </x-app-shell>

    <style>
        @keyframes importbar {
            0% { transform: translateX(-120%); }
            100% { transform: translateX(320%); }
        }
    </style>
    <script>
        function importPreviewTable(url) {
            return {
                url: url,
                rows: [],
                loading: false,
                importing: false,
                q: '',
                status: 'all',
                page: 1,
                perPage: 25,
                meta: { total: 0, filtered: 0, page: 1, per_page: 25, last_page: 1, from: 0, to: 0 },
                async fetchRows() {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams({
                            q: this.q,
                            status: this.status,
                            page: this.page,
                            per_page: this.perPage,
                        });
                        const res = await fetch(this.url + '?' + params.toString(), {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const json = await res.json();
                        this.rows = json.data || [];
                        this.meta = json.meta || this.meta;
                    } catch (e) {
                        this.rows = [];
                    } finally {
                        this.loading = false;
                    }
                },
                prevPage() {
                    if (this.meta.page > 1) { this.page = this.meta.page - 1; this.fetchRows(); }
                },
                nextPage() {
                    if (this.meta.page < this.meta.last_page) { this.page = this.meta.page + 1; this.fetchRows(); }
                },
                startImport(event) {
                    if (this.importing) { event.preventDefault(); return; }
                    this.importing = true;
                }
            };
        }
    </script>
</x-app-layout>
