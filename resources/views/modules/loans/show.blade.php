<x-app-layout>
    <x-slot name="title">Detail Peminjaman</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $status = $loan->status;
            $statusClass = match ($status) {
                \App\Enums\LoanStatus::Dipinjam => 'bg-[#eef4ff] text-[#3056a0]',
                \App\Enums\LoanStatus::Dikembalikan => 'bg-[#e9f7ee] text-[#1e7a3d]',
                \App\Enums\LoanStatus::Terlambat => 'bg-[#fdf2f1] text-[#c0392b]',
                \App\Enums\LoanStatus::Hilang => 'bg-[#f2f2f2] text-[#606060]',
                default => 'bg-[#f2f2f2] text-[#606060]',
            };

            $copyIndex = $availableCopies->map(fn ($copy) => [
                'id' => $copy->id,
                'barcode' => (string) ($copy->barcode ?? ''),
                'qr_token' => (string) ($copy->qr_token ?? ''),
                'inventory_number' => (string) ($copy->inventory_number ?? ''),
            ])->values()->all();

            $returnableItems = $items->filter(fn ($item) => in_array($item->status?->value, ['dipinjam', 'terlambat'], true))->values();
            $returnableJs = $returnableItems->map(fn ($item) => [
                'id' => $item->id,
                'title' => $item->bookCopy?->book?->title ?: '-',
                'inventory_number' => $item->bookCopy?->inventory_number ?: '-',
                'due_date' => $item->due_date?->toDateString() ?? '',
                'due_date_label' => $item->due_date?->translatedFormat('d M Y') ?: '-',
            ])->values()->all();
        @endphp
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

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]"><a href="{{ route('loans.index') }}" class="hover:text-[#C9402F] hover:underline">Peminjaman</a> / Detail</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $loan->loan_no }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Detail transaksi dan item peminjaman.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
                <a href="{{ route('loans.edit', $loan) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Edit</a>
            </div>
        </div>

        <div class="w-full space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="mb-3 text-[13px] font-semibold text-[#0f0f0f]">Informasi Peminjaman</h3>
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-[11px] font-medium text-[#606060]">No. Pinjam</dt><dd class="mt-1 font-mono text-[12px] text-[#0f0f0f]">{{ $loan->loan_no }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Anggota</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $loan->member?->name ?: '-' }} <span class="text-[#909090]">{{ $loan->member?->member_no }}</span></dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Petugas</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $loan->user?->name ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Tanggal Pinjam</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $loan->loan_date?->translatedFormat('d M Y') ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Jenis</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $loan->loan_type === 'paket_kelas' ? 'Paket Kelas' : 'Reguler' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Status</dt><dd class="mt-1"><span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $statusClass }}">{{ $status?->label() ?: '-' }}</span></dd></div>
                    <div class="sm:col-span-2 lg:col-span-3"><dt class="text-[11px] font-medium text-[#606060]">Catatan</dt><dd class="mt-1 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $loan->notes ?: '-' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4"
                 x-data="{
                     selectedCopyId: @js(old('book_copy_id', '')),
                     showBookPicker: false,
                     copySearch: '',
                     copies: @js($copyIndex),
                     initSelect() {
                         if (typeof window.jQuery === 'undefined' || !window.jQuery.fn || !window.jQuery.fn.select2) {
                             setTimeout(() => this.initSelect(), 80);
                             return;
                         }
                         const self = this;
                         const $el = window.jQuery(this.$refs.copySelect);
                         if (!$el.length) return;
                         if (!$el.hasClass('select2-hidden-accessible')) {
                             $el.select2({
                                 width: '100%',
                                 placeholder: 'Cari judul / barcode / QR code / no. inventaris...',
                                 allowClear: true,
                                 matcher(params, data) {
                                     if (!params.term || !params.term.trim()) return data;
                                     const term = params.term.trim().toLowerCase();
                                     const text = (data.text || '').toLowerCase();
                                     const searchAttr = data.element ? (data.element.dataset.search || '').toLowerCase() : '';
                                     return (text.includes(term) || searchAttr.includes(term)) ? data : null;
                                 }
                             });
                             $el.on('change', function () {
                                 self.selectedCopyId = this.value || '';
                             });
                         }
                         if (this.selectedCopyId) {
                             $el.val(this.selectedCopyId).trigger('change.select2');
                         }
                     },
                     openPicker() {
                         this.showBookPicker = true;
                         this.$nextTick(() => this.$refs.modalSearch?.focus());
                     },
                     pickCopy(id) {
                         this.selectedCopyId = id;
                         if (window.jQuery && this.$refs.copySelect) {
                             window.jQuery(this.$refs.copySelect).val(id).trigger('change');
                         } else if (this.$refs.copySelect) {
                             this.$refs.copySelect.value = id;
                         }
                         this.showBookPicker = false;
                     },
                     pickExactCode() {
                         const q = this.copySearch.trim().toLowerCase();
                         if (!q) return;
                         const match = this.copies.find(c =>
                             c.barcode.toLowerCase() === q ||
                             c.qr_token.toLowerCase() === q ||
                             c.inventory_number.toLowerCase() === q
                         );
                         if (match) {
                             this.pickCopy(match.id);
                         }
                     },
                     matchesSearch(text) {
                         const q = this.copySearch.trim().toLowerCase();
                         return !q || text.toLowerCase().includes(q);
                     }
                 }"
                 x-init="initSelect()"
                 @keydown.escape.window="showBookPicker = false">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Tambah Buku ke Peminjaman</h3>
                        <p class="text-[11px] text-[#606060]">Cari lewat dropdown (judul, barcode, QR code, no. inventaris) atau klik Daftar Pilihan Buku.</p>
                    </div>
                    <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $availableCopies->count() }} buku tersedia</span>
                </div>

                @if ($errors->any())
                    <div class="mb-3 rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
                        <ul class="list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('loans.items.store', $loan) }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="book_copy_id">Buku / Eksemplar <span class="text-[#c0392b]">*</span></label>
                        <select id="book_copy_id" x-ref="copySelect" name="book_copy_id" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f]" required>
                            <option value="">-- Pilih buku / eksemplar --</option>
                            @foreach ($availableCopies as $copy)
                                @php
                                    $optionSearch = implode(' ', array_filter([
                                        $copy->book?->title,
                                        $copy->book?->author,
                                        $copy->book?->isbn,
                                        $copy->inventory_number,
                                        $copy->barcode,
                                        $copy->qr_token,
                                        $copy->shelf?->code,
                                    ]));
                                @endphp
                                <option value="{{ $copy->id }}"
                                        data-search="{{ $optionSearch }}"
                                        @selected(old('book_copy_id') === $copy->id)>{{ $copy->book?->title ?: '-' }} — {{ $copy->inventory_number ?: ($copy->barcode ?: $copy->id) }}{{ $copy->shelf?->code ? ' (Rak '.$copy->shelf->code.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="due_date">Jatuh Tempo <span class="text-[#c0392b]">*</span></label>
                        <input id="due_date" name="due_date" type="date" value="{{ old('due_date', $defaultDueDate) }}" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="notes_item">Catatan</label>
                        <input id="notes_item" name="notes" type="text" value="{{ old('notes') }}" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Opsional">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-[10px] text-[#909090]">Jatuh tempo default mengikuti jenis anggota ({{ (int) ($loan->member?->memberType?->borrow_days ?? 7) }} hari).</p>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="openPicker()"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#d8d8d8] bg-white px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">
                                Daftar Pilihan Buku
                                <span class="rounded-full bg-[#f2f2f2] px-2 py-0.5 text-[10px] font-semibold text-[#606060]">{{ $availableCopies->count() }}</span>
                            </button>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Tambah Buku</button>
                        </div>
                    </div>
                </form>

                <!-- Modal Daftar Pilihan Buku Tersedia -->
                <div x-show="showBookPicker"
                     x-cloak
                     x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 p-4"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="book-picker-title">
                    <div @click.outside="showBookPicker = false"
                         class="w-full max-w-3xl rounded-2xl border border-[#e5e5e5] bg-white shadow-xl overflow-hidden">
                        <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-5 py-3.5">
                            <div>
                                <h4 id="book-picker-title" class="text-[14px] font-bold text-[#0f0f0f]">Daftar Pilihan Buku Tersedia</h4>
                                <p class="text-[11px] text-[#606060]">Cari berdasarkan judul, penulis, ISBN, no. inventaris, barcode, atau QR code.</p>
                            </div>
                            <button type="button" @click="showBookPicker = false" aria-label="Tutup"
                                    class="rounded-lg p-1.5 text-[#606060] hover:bg-[#f2f2f2] hover:text-[#0f0f0f] cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="p-4 border-b border-[#efefef] bg-[#fafafa]">
                            <input type="text"
                                   x-ref="modalSearch"
                                   x-model.debounce.150ms="copySearch"
                                   @keydown.enter.prevent="pickExactCode()"
                                   placeholder="Scan / ketik barcode, QR code, judul, penulis, ISBN, atau rak..."
                                   class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        </div>

                        <div class="max-h-96 overflow-y-auto">
                            @if ($availableCopies->isEmpty())
                                <div class="px-5 py-10 text-center text-[12px] text-[#606060]">
                                    Belum ada eksemplar buku dengan status <strong>Di Rak</strong> yang tersedia untuk dipinjam.
                                </div>
                            @else
                                <table class="min-w-full text-[12px]">
                                    <thead class="sticky top-0 bg-[#fafafa] border-b border-[#e5e5e5] text-left text-[#606060]">
                                        <tr>
                                            <th class="px-4 py-2.5 text-[11px] font-medium">Judul Buku</th>
                                            <th class="px-4 py-2.5 text-[11px] font-medium">Inventaris / Barcode / QR</th>
                                            <th class="px-4 py-2.5 text-[11px] font-medium">Rak</th>
                                            <th class="px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#efefef]">
                                        @foreach ($availableCopies as $copy)
                                            @php
                                                $searchHaystack = implode(' ', array_filter([
                                                    $copy->book?->title,
                                                    $copy->book?->author,
                                                    $copy->book?->isbn,
                                                    $copy->inventory_number,
                                                    $copy->barcode,
                                                    $copy->qr_token,
                                                    $copy->shelf?->code,
                                                ]));
                                            @endphp
                                            <tr x-show="matchesSearch(@js($searchHaystack))"
                                                :class="selectedCopyId === @js($copy->id) ? 'bg-[#fdf2f1]' : 'hover:bg-[#fafafa]'">
                                                <td class="px-4 py-2.5">
                                                    <div class="font-medium text-[#0f0f0f]">{{ $copy->book?->title ?: '-' }}</div>
                                                    @if ($copy->book?->author || $copy->book?->isbn)
                                                        <div class="text-[10px] text-[#808080]">
                                                            {{ $copy->book?->author ?: '' }}{{ $copy->book?->author && $copy->book?->isbn ? ' · ' : '' }}{{ $copy->book?->isbn ? 'ISBN '.$copy->book->isbn : '' }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2.5 font-mono text-[11px] text-[#606060]">
                                                    <div>{{ $copy->inventory_number ?: '-' }}</div>
                                                    @if ($copy->barcode)
                                                        <div class="text-[10px] text-[#909090]">BC: {{ $copy->barcode }}</div>
                                                    @endif
                                                    @if ($copy->qr_token)
                                                        <div class="text-[10px] text-[#909090]">QR: {{ $copy->qr_token }}</div>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2.5 text-[#606060]">{{ $copy->shelf?->code ?: '-' }}</td>
                                                <td class="px-4 py-2.5 text-right">
                                                    <button type="button"
                                                            @click="pickCopy(@js($copy->id))"
                                                            :class="selectedCopyId === @js($copy->id) ? 'bg-[#C9402F] text-white' : 'border border-[#d8d8d8] bg-white text-[#0f0f0f] hover:border-[#C9402F] hover:text-[#C9402F]'"
                                                            class="inline-flex items-center rounded-lg px-2.5 py-1 text-[11px] font-semibold transition cursor-pointer">
                                                        <span x-text="selectedCopyId === @js($copy->id) ? 'Dipilih' : 'Pilih'"></span>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- ITEM PEMINJAMAN + MODAL PENGEMBALIAN & MODAL KONFIRMASI HAPUS -->
            <!-- ============================================================= -->
            <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white"
                 x-data="{
                     deleteOpen: false,
                     deleteAction: '',
                     deleteName: '',
                     returnOpen: false,
                     returnDate: @js($today),
                     finePerDay: {{ $finePerDay }},
                     returnableItems: @js($returnableJs),
                     selectedItemIds: [],
                     openDeleteModal(action, name) {
                         this.deleteAction = action;
                         this.deleteName = name;
                         this.deleteOpen = true;
                     },
                     openReturnModal(ids) {
                         this.selectedItemIds = [...ids];
                         this.returnOpen = true;
                     },
                     toggleAllReturn(checked) {
                         this.selectedItemIds = checked ? this.returnableItems.map(i => i.id) : [];
                     },
                     lateDaysFor(dueDate) {
                         if (!dueDate || !this.returnDate) return 0;
                         const due = new Date(dueDate + 'T00:00:00');
                         const ret = new Date(this.returnDate + 'T00:00:00');
                         const diff = Math.floor((ret - due) / 86400000);
                         return diff > 0 ? diff : 0;
                     },
                     fineFor(dueDate) {
                         return this.lateDaysFor(dueDate) * this.finePerDay;
                     },
                     get totalFine() {
                         return this.returnableItems
                             .filter(i => this.selectedItemIds.includes(i.id))
                             .reduce((sum, i) => sum + this.fineFor(i.due_date), 0);
                     },
                     formatRp(val) {
                         return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
                     }
                 }"
                 @keydown.escape.window="deleteOpen = false; returnOpen = false">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Item Peminjaman</h3>
                        <p class="text-[12px] text-[#606060]">Buku yang dipinjam pada transaksi ini. Pengembalian bisa diproses per item atau sekaligus.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($returnableItems->isNotEmpty())
                            <button type="button"
                                    @click="openReturnModal(returnableItems.map(i => i.id))"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#23866F] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#1c6f5c] cursor-pointer">
                                Kembalikan Semua Buku ({{ $returnableItems->count() }})
                            </button>
                        @endif
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $items->count() }} item</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]"><tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                            <th class="px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                            <th class="px-4 py-2.5 text-[11px] font-medium">Jatuh Tempo</th>
                            <th class="px-4 py-2.5 text-[11px] font-medium">Dikembalikan</th>
                            <th class="px-4 py-2.5 text-[11px] font-medium">Status &amp; Denda</th>
                            <th class="px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                        </tr></thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse ($items as $item)
                                @php
                                    $iStatus = $item->status;
                                    $iClass = match ($iStatus) {
                                        \App\Enums\LoanStatus::Dipinjam => 'bg-[#eef4ff] text-[#3056a0]',
                                        \App\Enums\LoanStatus::Dikembalikan => 'bg-[#e9f7ee] text-[#1e7a3d]',
                                        \App\Enums\LoanStatus::Terlambat => 'bg-[#fdf2f1] text-[#c0392b]',
                                        \App\Enums\LoanStatus::Hilang => 'bg-[#f2f2f2] text-[#606060]',
                                        default => 'bg-[#f2f2f2] text-[#606060]',
                                    };
                                    $canReturn = in_array($iStatus?->value, ['dipinjam', 'terlambat'], true);
                                    $itemTitle = $item->bookCopy?->book?->title ?: '-';
                                    $estLateDays = ($canReturn && $item->due_date && now()->startOfDay()->gt($item->due_date->copy()->startOfDay()))
                                        ? (int) $item->due_date->copy()->startOfDay()->diffInDays(now()->startOfDay())
                                        : 0;
                                    $estFine = $estLateDays * $finePerDay;
                                @endphp
                                <tr class="align-top hover:bg-[#fafafa]">
                                    <td class="px-4 py-2.5">
                                        <div class="font-medium text-[#0f0f0f]">{{ $itemTitle }}</div>
                                        <div class="text-[10px] text-[#909090] font-mono">{{ $item->bookCopy?->inventory_number ?: '-' }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]">{{ $item->due_date?->translatedFormat('d M Y') ?: '-' }}</td>
                                    <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]">{{ $item->returned_at?->translatedFormat('d M Y') ?: '-' }}</td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $iClass }}">{{ $iStatus?->label() ?: '-' }}</span>
                                        @if ($item->fine)
                                            <div class="mt-1 text-[10px] font-semibold {{ $item->fine->is_paid ? 'text-[#1e7a3d]' : 'text-[#c0392b]' }}">
                                                Denda Rp {{ number_format((float) $item->fine->amount, 0, ',', '.') }}
                                                ({{ $item->fine->is_paid ? 'Lunas' : 'Belum Lunas' }})
                                            </div>
                                        @elseif ($estFine > 0)
                                            <div class="mt-1 text-[10px] font-semibold text-[#c0392b]">
                                                Terlambat {{ $estLateDays }} hr · Est. Denda Rp {{ number_format($estFine, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($canReturn)
                                                <button type="button"
                                                        @click="openReturnModal([@js($item->id)])"
                                                        class="inline-flex items-center rounded-lg bg-[#23866F] px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-[#1c6f5c] cursor-pointer">
                                                    Proses Pengembalian
                                                </button>
                                                <button type="button"
                                                        @click="openDeleteModal(@js(route('loans.items.destroy', [$loan, $item])), @js($itemTitle . ' (' . ($item->bookCopy?->inventory_number ?: '-') . ')'))"
                                                        class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0] cursor-pointer">
                                                    Hapus
                                                </button>
                                            @else
                                                <span class="text-[11px] text-[#909090]">Selesai</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-10 text-center text-[12px] text-[#606060]">Belum ada item peminjaman. Tambahkan buku lewat form di atas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Modal Konfirmasi Hapus Item -->
                <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/45" @click="deleteOpen = false"></div>
                    <div class="relative w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-[#e5e5e5]">
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus item peminjaman?</h3>
                        <p class="mt-1.5 text-[12px] text-[#606060]">
                            Buku <span class="font-semibold text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus dari transaksi ini dan dikembalikan ke status <strong>Di Rak</strong>.
                        </p>
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="button" @click="deleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                            <form :action="deleteAction" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] cursor-pointer">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Pengembalian Buku (1 atau lebih / semua) -->
                <div x-show="returnOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-black/45" @click="returnOpen = false"></div>
                    <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-xl border border-[#e5e5e5] overflow-hidden">
                        <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-5 py-3.5">
                            <div>
                                <h3 class="text-[14px] font-bold text-[#0f0f0f]">Proses Pengembalian Buku</h3>
                                <p class="text-[11px] text-[#606060]">Pilih satu atau lebih buku yang dikembalikan pada transaksi {{ $loan->loan_no }}.</p>
                            </div>
                            <button type="button" @click="returnOpen = false" aria-label="Tutup" class="rounded-lg p-1.5 text-[#606060] hover:bg-[#f2f2f2] cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('loans.items.return', $loan) }}" class="p-5 space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="modal_returned_at">Tanggal Pengembalian <span class="text-[#c0392b]">*</span></label>
                                    <input id="modal_returned_at" name="returned_at" type="date" x-model="returnDate"
                                           class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="modal_return_condition">Kondisi Buku <span class="text-[#c0392b]">*</span></label>
                                    <select id="modal_return_condition" name="return_condition"
                                            class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" required>
                                        @foreach ($conditions as $cond)
                                            <option value="{{ $cond->value }}">{{ $cond->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Daftar Buku yang Dipilih untuk Dikembalikan -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[12px] font-semibold text-[#0f0f0f]">Pilih Buku (<span x-text="selectedItemIds.length"></span> dipilih)</span>
                                    <label class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#606060] cursor-pointer">
                                        <input type="checkbox"
                                               :checked="selectedItemIds.length > 0 && selectedItemIds.length === returnableItems.length"
                                               @change="toggleAllReturn($event.target.checked)"
                                               class="rounded border-[#d8d8d8] text-[#23866F] focus:ring-[#23866F]">
                                        Pilih Semua
                                    </label>
                                </div>
                                <div class="max-h-52 overflow-y-auto rounded-xl border border-[#e5e5e5] divide-y divide-[#efefef]">
                                    <template x-for="item in returnableItems" :key="item.id">
                                        <label class="flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-[#fafafa] cursor-pointer">
                                            <div class="flex items-start gap-2.5 min-w-0">
                                                <input type="checkbox" name="loan_item_ids[]" :value="item.id" x-model="selectedItemIds"
                                                       class="mt-0.5 rounded border-[#d8d8d8] text-[#23866F] focus:ring-[#23866F]">
                                                <div class="min-w-0">
                                                    <div class="text-[12px] font-medium text-[#0f0f0f] truncate" x-text="item.title"></div>
                                                    <div class="text-[10px] text-[#808080]">
                                                        <span class="font-mono" x-text="item.inventory_number"></span> · Jatuh tempo <span x-text="item.due_date_label"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="shrink-0 text-right">
                                                <template x-if="lateDaysFor(item.due_date) > 0">
                                                    <div>
                                                        <span class="inline-flex rounded-full bg-[#fdf2f1] px-2 py-0.5 text-[10px] font-semibold text-[#c0392b]"
                                                              x-text="'Terlambat ' + lateDaysFor(item.due_date) + ' hr'"></span>
                                                        <div x-show="finePerDay > 0" class="mt-0.5 text-[11px] font-bold text-[#c0392b]"
                                                             x-text="formatRp(fineFor(item.due_date))"></div>
                                                    </div>
                                                </template>
                                                <template x-if="lateDaysFor(item.due_date) === 0">
                                                    <span class="inline-flex rounded-full bg-[#e9f7ee] px-2 py-0.5 text-[10px] font-semibold text-[#1e7a3d]">Tepat waktu</span>
                                                </template>
                                            </div>
                                        </label>
                                    </template>
                                </div>
                            </div>

                            <!-- Info Denda (tampil otomatis bila ada denda > 0) -->
                            <div x-show="totalFine > 0" x-cloak class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[12px] font-bold text-[#c0392b]">Total Denda Keterlambatan</p>
                                        <p class="text-[11px] text-[#a5342a]">Tarif denda: <span x-text="formatRp(finePerDay)"></span> / hari per buku</p>
                                    </div>
                                    <p class="text-[16px] font-extrabold text-[#c0392b]" x-text="formatRp(totalFine)"></p>
                                </div>
                                <label class="mt-2.5 inline-flex items-center gap-2 text-[11px] font-medium text-[#0f0f0f] cursor-pointer">
                                    <input type="checkbox" name="fine_paid" value="1" class="rounded border-[#d8d8d8] text-[#23866F] focus:ring-[#23866F]">
                                    Tandai denda sudah dibayar (Lunas)
                                </label>
                            </div>

                            <div>
                                <label class="mb-1 block text-[12px] font-medium text-[#0f0f0f]" for="modal_adjust_note">Catatan Pengembalian</label>
                                <input id="modal_adjust_note" name="adjust_note" type="text" placeholder="Opsional..."
                                       class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#efefef]">
                                <button type="button" @click="returnOpen = false" class="rounded-lg border border-[#d3d3d3] px-3.5 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7] cursor-pointer">Batal</button>
                                <button type="submit"
                                        :disabled="selectedItemIds.length === 0"
                                        :class="selectedItemIds.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#1c6f5c] cursor-pointer'"
                                        class="rounded-lg bg-[#23866F] px-4 py-2 text-[12px] font-semibold text-white transition">
                                    Simpan Pengembalian (<span x-text="selectedItemIds.length"></span>)
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
