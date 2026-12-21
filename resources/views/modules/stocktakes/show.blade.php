@php
    $statusClass = match ($stocktake->status) {
        \App\Enums\StocktakeStatus::Draft => 'bg-[#f2f2f2] text-[#606060]',
        \App\Enums\StocktakeStatus::Berlangsung => 'bg-[#E8EEFB] text-[#2f5fb3]',
        \App\Enums\StocktakeStatus::Selesai => 'bg-[#E7F5F0] text-[#23866F]',
        \App\Enums\StocktakeStatus::Dibatalkan => 'bg-[#fdf2f1] text-[#c0392b]',
    };

    $locationLabel = fn (?string $value) => $value ? (\App\Enums\CopyLocation::tryFrom($value)?->label() ?? ucfirst(str_replace('_', ' ', $value))) : '-';
    $conditionLabel = fn (?string $value) => $value ? (\App\Enums\CopyCondition::tryFrom($value)?->label() ?? ucfirst($value)) : '-';
    $progress = $totalItems > 0 ? (int) round(($matchedItems / $totalItems) * 100) : 0;

    $itemData = $items->map(function ($item) use ($stocktake, $locationLabel, $conditionLabel) {
        $copy = $item->bookCopy;

        return [
            'id' => $item->id,
            'label' => trim(implode(' · ', array_filter([
                $copy?->inventory_number,
                $copy?->book?->title,
                $copy?->barcode,
            ]))),
            'expected_location_label' => $locationLabel($item->expected_location),
            'expected_condition_label' => $conditionLabel($item->expected_condition),
            'found_location' => $item->found_location,
            'found_condition' => $item->found_condition,
            'note' => $item->note,
            'update_url' => route('stocktakes.items.update', [$stocktake, $item]),
            'delete_url' => route('stocktakes.items.destroy', [$stocktake, $item]),
        ];
    })->values();
@endphp

<x-app-layout>
    <x-slot name="title">{{ $stocktake->code }}</x-slot>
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

        <script id="stocktake-item-data" type="application/json">@json($itemData)</script>
        <script id="stocktake-copy-data" type="application/json">@json($copyOptions)</script>
        <script id="stocktake-location-data" type="application/json">@json($locations)</script>
        <script id="stocktake-condition-data" type="application/json">@json($conditions)</script>

        <div x-data="{
            items: JSON.parse(document.getElementById('stocktake-item-data').textContent),
            copies: JSON.parse(document.getElementById('stocktake-copy-data').textContent),
            locations: JSON.parse(document.getElementById('stocktake-location-data').textContent),
            conditions: JSON.parse(document.getElementById('stocktake-condition-data').textContent),
            selectedCopy: @js(old('book_copy_id', '')),
            foundLocation: @js(old('found_location', '')),
            foundCondition: @js(old('found_condition', '')),
            editOpen: false,
            deleteOpen: false,
            selected: { id: '', label: '', expected_location_label: '', expected_condition_label: '', found_location: '', found_condition: '', note: '', update_url: '', delete_url: '' },
            init() {
                if (this.selectedCopy && this.foundLocation === '' && this.foundCondition === '') {
                    this.onCopyChange();
                }
                this.initCopySelect();
            },
            initCopySelect() {
                const element = this.$refs.copySelect;
                if (!element || typeof window.jQuery === 'undefined' || !window.jQuery.fn.select2) {
                    return;
                }

                const $select = window.jQuery(element);
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    width: '100%',
                    placeholder: 'Pilih eksemplar...',
                    allowClear: true,
                    language: {
                        noResults: () => 'Eksemplar tidak ditemukan',
                        searching: () => 'Mencari...'
                    }
                });

                $select.val(this.selectedCopy || null).trigger('change.select2');
                $select.on('change', (event) => {
                    this.selectedCopy = event.target.value;
                    this.onCopyChange();
                });
            },
            get selectedCopyData() {
                return this.copies.find((copy) => copy.id === this.selectedCopy) || null;
            },
            onCopyChange() {
                const copy = this.selectedCopyData;
                if (copy) {
                    this.foundLocation = copy.expected_location || '';
                    this.foundCondition = copy.expected_condition || '';
                }
            },
            emptyItem() {
                return { id: '', label: '', expected_location_label: '', expected_condition_label: '', found_location: '', found_condition: '', note: '', update_url: '', delete_url: '' };
            },
            openEdit(id) {
                this.selected = this.items.find((item) => item.id === id) || this.emptyItem();
                this.editOpen = this.selected.id !== '';
            },
            closeEdit() {
                this.editOpen = false;
                this.selected = this.emptyItem();
            },
            openDelete(id) {
                this.selected = this.items.find((item) => item.id === id) || this.emptyItem();
                this.deleteOpen = this.selected.id !== '';
            },
            closeDelete() {
                this.deleteOpen = false;
                this.selected = this.emptyItem();
            }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Stok Opname</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $stocktake->title }}</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-2 text-[12px] text-[#606060]">
                        <span class="font-mono">{{ $stocktake->code }}</span>
                        <span>&middot;</span>
                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $statusClass }}">{{ $stocktake->status->label() }}</span>
                        <span>&middot;</span>
                        <span>{{ $stocktake->shelf?->code ?: 'Semua rak' }}</span>
                        <span>&middot;</span>
                        <span>{{ $totalItems }} eksemplar</span>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('stocktakes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali
                    </a>
                    <a href="{{ route('stocktakes.edit', $stocktake) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Sesi
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <p class="text-[11px] font-medium text-[#606060]">Total eksemplar</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#0f0f0f]">{{ $totalItems }}</p>
                    </div>
                    <div class="rounded-xl border border-[#cfe7d8] bg-[#f3faf6] p-4">
                        <p class="text-[11px] font-medium text-[#3d7a55]">Sesuai</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#1e7a3d]">{{ $matchedItems }}</p>
                    </div>
                    <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf6f4] p-4">
                        <p class="text-[11px] font-medium text-[#a7483a]">Selisih</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#c0392b]">{{ $discrepancyItems }}</p>
                    </div>
                    <div class="rounded-xl border border-[#F0D9A8] bg-[#FFFAED] p-4">
                        <p class="text-[11px] font-medium text-[#8a5a10]">Belum dicek</p>
                        <p class="mt-1 text-[22px] font-bold leading-none text-[#8a5a10]">{{ $uncheckedItems }}</p>
                    </div>
                </div>

                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Progres Pemeriksaan</h3>
                            <p class="text-[11px] text-[#606060]">{{ $matchedItems }} dari {{ $totalItems }} eksemplar sesuai.</p>
                        </div>
                        <span class="text-[18px] font-bold text-[#0f0f0f]">{{ $progress }}%</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#efefef]">
                        <div class="h-full rounded-full bg-[#23866F]" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Informasi Sesi</h3>
                    <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-3 text-[12px] sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-[11px] text-[#606060]">Rak</p>
                            <p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $stocktake->shelf ? $stocktake->shelf->code.' · '.$stocktake->shelf->name : 'Semua rak' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#606060]">Petugas</p>
                            <p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $stocktake->creator?->name ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#606060]">Mulai</p>
                            <p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $stocktake->started_at?->translatedFormat('d M Y H.i') ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#606060]">Selesai</p>
                            <p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $stocktake->finished_at?->translatedFormat('d M Y H.i') ?: '-' }}</p>
                        </div>
                    </div>
                    @if ($stocktake->note)
                        <div class="mt-3 border-t border-[#efefef] pt-3">
                            <p class="text-[11px] text-[#606060]">Catatan</p>
                            <p class="mt-0.5 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $stocktake->note }}</p>
                        </div>
                    @endif
                </div>

                @if ($canEditItems)
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Tambah Eksemplar</h3>
                                <p class="text-[11px] text-[#606060]">Pilih eksemplar, lalu sesuaikan lokasi dan kondisi hasil pemeriksaan.</p>
                            </div>
                            @if ($stocktake->shelf_id)
                                <form method="POST" action="{{ route('stocktakes.items.load-shelf', $stocktake) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                                        Muat semua eksemplar rak
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if (count($copyOptions) === 0)
                            <div class="mt-3 rounded-lg border border-[#F0D9A8] bg-[#FFFAED] px-4 py-3 text-[11px] text-[#8a5a10]">
                                Semua eksemplar pada cakupan sesi ini sudah dimasukkan. Pilih rak lain melalui edit sesi jika diperlukan.
                            </div>
                        @else
                            <form method="POST" action="{{ route('stocktakes.items.store', $stocktake) }}" class="mt-3 space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="book_copy_id">Eksemplar <span class="text-[#c0392b]">*</span></label>
                                        <select id="book_copy_id" name="book_copy_id" x-ref="copySelect" data-placeholder="Pilih eksemplar..." class="w-full" required>
                                            <option value=""></option>
                                            @foreach ($copyOptions as $copy)
                                                <option value="{{ $copy['id'] }}" @selected(old('book_copy_id') === $copy['id'])>{{ $copy['label'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('book_copy_id')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="note">Catatan</label>
                                        <input id="note" name="note" type="text" value="{{ old('note') }}" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Catatan hasil pemeriksaan...">
                                        @error('note')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div x-show="selectedCopyData" x-cloak class="rounded-lg bg-[#fafafa] px-3 py-2 text-[11px] text-[#606060]">
                                    <span class="font-medium text-[#0f0f0f]" x-text="selectedCopyData?.book"></span>
                                    <span> &middot; </span>
                                    <span x-text="'Rak ' + selectedCopyData?.shelf"></span>
                                    <span> &middot; </span>
                                    <span x-text="'Ekspektasi: ' + selectedCopyData?.expected_location_label + ', kondisi ' + selectedCopyData?.expected_condition_label"></span>
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="found_location">Lokasi Ditemukan</label>
                                        <select id="found_location" name="found_location" x-model="foundLocation" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                            <option value="">Belum dicek</option>
                                            <template x-for="location in locations" :key="location.value">
                                                <option :value="location.value" x-text="location.label"></option>
                                            </template>
                                        </select>
                                        @error('found_location')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="found_condition">Kondisi Ditemukan</label>
                                        <select id="found_condition" name="found_condition" x-model="foundCondition" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                            <option value="">Belum dicek</option>
                                            <template x-for="condition in conditions" :key="condition.value">
                                                <option :value="condition.value" x-text="condition.label"></option>
                                            </template>
                                        </select>
                                        @error('found_condition')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                                        Tambah Eksemplar
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @else
                    <div class="rounded-xl border border-[#F0D9A8] bg-[#FFFAED] px-4 py-3 text-[11px] text-[#8a5a10]">
                        Sesi ini sudah dikunci. Item tidak dapat ditambah, diubah, atau dihapus.
                    </div>
                @endif

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hasil Pemeriksaan</h3>
                            <p class="text-[12px] text-[#606060]">Ekspektasi lokasi/kondisi dibandingkan dengan hasil audit fisik.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $totalItems }} eksemplar</span>
                    </div>

                    @if ($items->isEmpty())
                        <div class="px-5 py-12 text-center">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada eksemplar</div>
                            <div class="mt-1 text-[12px] text-[#606060]">Tambahkan eksemplar atau muat semua eksemplar rak untuk memulai audit.</div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-[12px]">
                                <thead class="bg-[#fafafa]">
                                    <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                        <th class="px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Lokasi</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kondisi</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Status</th>
                                        <th class="px-4 py-2.5 text-[11px] font-medium">Catatan</th>
                                        @if ($canEditItems)
                                            <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#efefef]">
                                    @foreach ($items as $item)
                                        @php
                                            $unchecked = $item->found_location === null && $item->found_condition === null;
                                            $itemStatus = $unchecked ? 'Belum dicek' : ($item->is_matched ? 'Sesuai' : 'Selisih');
                                            $itemStatusClass = $unchecked
                                                ? 'bg-[#FFFAED] text-[#8a5a10]'
                                                : ($item->is_matched ? 'bg-[#E7F5F0] text-[#23866F]' : 'bg-[#fdf2f1] text-[#c0392b]');
                                        @endphp
                                        <tr class="align-top hover:bg-[#fafafa]">
                                            <td class="max-w-[280px] px-4 py-2.5">
                                                <div class="truncate font-medium text-[#0f0f0f]" title="{{ $item->bookCopy?->book?->title }}">{{ $item->bookCopy?->book?->title ?: '-' }}</div>
                                                <div class="truncate font-mono text-[11px] text-[#606060]">{{ $item->bookCopy?->inventory_number ?: 'Tanpa nomor induk' }}</div>
                                                <div class="truncate text-[10px] text-[#909090]">{{ $item->bookCopy?->barcode ?: 'Tanpa barcode' }} &middot; Rak {{ $item->bookCopy?->shelf?->code ?: '-' }}</div>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                                <div>{{ $locationLabel($item->expected_location) }}</div>
                                                @if ($item->found_location !== null)
                                                    <div class="text-[11px] font-medium text-[#0f0f0f]">&rarr; {{ $locationLabel($item->found_location) }}</div>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">
                                                <div>{{ $conditionLabel($item->expected_condition) }}</div>
                                                @if ($item->found_condition !== null)
                                                    <div class="text-[11px] font-medium text-[#0f0f0f]">&rarr; {{ $conditionLabel($item->found_condition) }}</div>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5">
                                                <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $itemStatusClass }}">{{ $itemStatus }}</span>
                                            </td>
                                            <td class="max-w-[220px] px-4 py-2.5 text-[#606060]">
                                                {{ $item->note ? \Illuminate\Support\Str::limit($item->note, 80) : '-' }}
                                            </td>
                                            @if ($canEditItems)
                                                <td class="px-4 py-2.5">
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        <button type="button" @click="openEdit(@js($item->id))" class="rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Periksa</button>
                                                        <button type="button" @click="openDelete(@js($item->id))" class="rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div x-show="editOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="closeEdit()"></div>
                <div x-show="editOpen" x-transition @keydown.escape.window="closeEdit()" class="relative w-full max-w-lg rounded-2xl border border-[#e5e5e5] bg-white p-5 shadow-2xl">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Periksa Eksemplar</h3>
                            <p class="mt-1 truncate text-[11px] text-[#606060]" x-text="selected?.label"></p>
                        </div>
                        <button type="button" @click="closeEdit()" class="text-[#909090] hover:text-[#0f0f0f]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form method="POST" :action="selected ? selected.update_url : ''" class="mt-4 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <p class="text-[11px] text-[#606060]">Ekspektasi</p>
                                <p class="mt-0.5 text-[12px] font-medium text-[#0f0f0f]">
                                    <span x-text="selected?.expected_location_label"></span>
                                    <span> &middot; </span>
                                    <span x-text="selected?.expected_condition_label"></span>
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="edit-found-location">Lokasi Ditemukan</label>
                                <select id="edit-found-location" name="found_location" x-model="selected.found_location" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                    <option value="">Belum dicek</option>
                                    <template x-for="location in locations" :key="location.value">
                                        <option :value="location.value" x-text="location.label"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="edit-found-condition">Kondisi Ditemukan</label>
                                <select id="edit-found-condition" name="found_condition" x-model="selected.found_condition" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                    <option value="">Belum dicek</option>
                                    <template x-for="condition in conditions" :key="condition.value">
                                        <option :value="condition.value" x-text="condition.label"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="edit-note">Catatan</label>
                                <textarea id="edit-note" name="note" rows="2" x-model="selected.note" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Catatan hasil pemeriksaan..."></textarea>
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" @click="closeEdit()" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Simpan Hasil</button>
                        </div>
                    </form>
                </div>
            </div>

            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="closeDelete()"></div>
                <div x-show="deleteOpen" x-transition @keydown.escape.window="closeDelete()" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Keluarkan eksemplar?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Eksemplar <span class="font-medium text-[#0f0f0f]" x-text="selected?.label"></span> akan dihapus dari sesi stok opname ini.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="closeDelete()" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form method="POST" :action="selected ? selected.delete_url : ''">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Keluarkan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
