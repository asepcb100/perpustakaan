<x-app-layout>
    <x-slot name="title">{{ $writeOff->document_number }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $status = $writeOff->status;
            $statusClass = match ($status) {
                \App\Enums\WriteOffStatus::Draft => 'bg-[#f2f2f2] text-[#606060]',
                \App\Enums\WriteOffStatus::Diajukan => 'bg-[#E8EEFB] text-[#2f5fb3]',
                \App\Enums\WriteOffStatus::Disetujui => 'bg-[#E7F5F0] text-[#23866F]',
                \App\Enums\WriteOffStatus::Ditolak => 'bg-[#fdf2f1] text-[#c0392b]',
            };
            $itemData = $items->map(function ($item) use ($writeOff) {
                $copy = $item->bookCopy;
                return [
                    'id' => $item->id,
                    'label' => trim(implode(' — ', array_filter([$copy?->inventory_number, $copy?->book?->title]))),
                    'book_copy_id' => $item->book_copy_id,
                    'condition' => $item->condition,
                    'book_value' => $item->book_value,
                    'reason' => $item->reason,
                    'note' => $item->note,
                    'update_url' => route('book-write-offs.items.update', [$writeOff, $item]),
                    'delete_url' => route('book-write-offs.items.destroy', [$writeOff, $item]),
                ];
            })->values();
        @endphp
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
            .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
            .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
            .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
            .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
        </style>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script id="writeoff-item-data" type="application/json">@json($itemData)</script>
        <script id="writeoff-copy-data" type="application/json">@json($copyOptions)</script>
        <script id="writeoff-condition-data" type="application/json">@json($conditions)</script>

        <div x-data="{
            items: JSON.parse(document.getElementById('writeoff-item-data').textContent),
            copies: JSON.parse(document.getElementById('writeoff-copy-data').textContent),
            conditions: JSON.parse(document.getElementById('writeoff-condition-data').textContent),
            selectedCopy: {{ \Illuminate\Support\Js::from(old('book_copy_id', '')) }},
            condition: {{ \Illuminate\Support\Js::from(old('condition', '')) }},
            bookValue: {{ \Illuminate\Support\Js::from(old('book_value', '')) }},
            reason: {{ \Illuminate\Support\Js::from(old('reason', '')) }},
            note: {{ \Illuminate\Support\Js::from(old('note', '')) }},
            editOpen: false, deleteOpen: false,
            selected: { id:'', label:'', book_copy_id:'', condition:'', book_value:'', reason:'', note:'', update_url:'', delete_url:'' },
            init() { this.initSelect2(); },
            initSelect2() {
                const self = this;
                if (!this.$refs.copySelect) return;
                const $copy = window.jQuery(this.$refs.copySelect);
                $copy.select2({ width: '100%', placeholder: 'Pilih eksemplar...', allowClear: true });
                $copy.val(this.selectedCopy || null).trigger('change.select2');
                $copy.on('change', function() {
                    self.selectedCopy = this.value;
                    const copy = self.copies.find((c) => c.id === self.selectedCopy);
                    if (copy) { self.condition = copy.condition || ''; self.bookValue = copy.book_value || ''; window.jQuery(self.$refs.condition).val(self.condition || null).trigger('change.select2'); }
                });
                const $cond = window.jQuery(this.$refs.condition);
                $cond.select2({ width: '100%', placeholder: 'Pilih kondisi...', allowClear: true });
                $cond.val(this.condition || null).trigger('change.select2');
                $cond.on('change', function() { self.condition = this.value; });
            },
            openEdit(id) {
                this.selected = this.items.find((i) => i.id === id) || this.selected;
                this.editOpen = !!this.selected.id;
                this.$nextTick(() => {
                    const $el = window.jQuery(this.$refs.editCondition);
                    if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
                    $el.select2({ width: '100%', placeholder: 'Pilih kondisi...', allowClear: true, dropdownParent: window.jQuery(this.$refs.editModal) });
                    $el.val(this.selected.condition || null).trigger('change.select2');
                    $el.off('change.edit').on('change.edit', () => { this.selected.condition = this.$refs.editCondition.value; });
                });
            },
            closeEdit() { this.editOpen = false; },
            openDelete(id) { this.selected = this.items.find((i) => i.id === id) || this.selected; this.deleteOpen = !!this.selected.id; },
            closeDelete() { this.deleteOpen = false; }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Penghapusan Buku</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $writeOff->document_number }}</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-2 text-[12px] text-[#606060]">
                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $statusClass }}">{{ $status->label() }}</span>
                        <span>·</span><span>{{ $items->count() }} item</span><span>·</span><span>Rp {{ number_format($calculatedTotal, 0, ',', '.') }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('book-write-offs.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
                    <a href="{{ route('book-write-offs.edit', $writeOff) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Edit Dokumen</a>
                </div>
            </div>

            <div class="w-full space-y-4">
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4"><p class="text-[11px] font-medium text-[#606060]">Total item</p><p class="mt-1 text-[22px] font-bold leading-none text-[#0f0f0f]">{{ $items->count() }}</p></div>
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4"><p class="text-[11px] font-medium text-[#606060]">Nilai total</p><p class="mt-1 text-[18px] font-bold leading-none text-[#0f0f0f]">Rp {{ number_format($calculatedTotal, 0, ',', '.') }}</p></div>
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4"><p class="text-[11px] font-medium text-[#606060]">Pengusul</p><p class="mt-1 text-[13px] font-semibold text-[#0f0f0f]">{{ $writeOff->proposer?->name ?: '-' }}</p></div>
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4"><p class="text-[11px] font-medium text-[#606060]">Penyetuju</p><p class="mt-1 text-[13px] font-semibold text-[#0f0f0f]">{{ $writeOff->approver?->name ?: '-' }}</p></div>
                </div>

                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Informasi Dokumen</h3>
                    <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-3 text-[12px] sm:grid-cols-2 lg:grid-cols-4">
                        <div><p class="text-[11px] text-[#606060]">Tanggal Pengajuan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $writeOff->proposed_at?->translatedFormat('d M Y') ?: '-' }}</p></div>
                        <div><p class="text-[11px] text-[#606060]">Tanggal Persetujuan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $writeOff->approved_at?->translatedFormat('d M Y') ?: '-' }}</p></div>
                        <div class="sm:col-span-2"><p class="text-[11px] text-[#606060]">Alasan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $writeOff->reason ?: '-' }}</p></div>
                    </div>
                    @if ($writeOff->note)<div class="mt-3 border-t border-[#efefef] pt-3"><p class="text-[11px] text-[#606060]">Catatan</p><p class="mt-0.5 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $writeOff->note }}</p></div>@endif
                </div>

                @if ($canEditItems)
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Tambah Item Penghapusan</h3>
                        <p class="text-[11px] text-[#606060]">Pilih eksemplar yang akan diusulkan/dihapus.</p>
                        @if (count($copyOptions) === 0)
                            <div class="mt-3 rounded-lg border border-[#F0D9A8] bg-[#FFFAED] px-4 py-3 text-[11px] text-[#8a5a10]">Tidak ada eksemplar tersedia untuk ditambahkan.</div>
                        @else
                            <form method="POST" action="{{ route('book-write-offs.items.store', $writeOff) }}" class="mt-3 space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="book_copy_id">Eksemplar <span class="text-[#c0392b]">*</span></label>
                                        <select id="book_copy_id" name="book_copy_id" x-ref="copySelect" class="w-full" required>
                                            <option value=""></option>
                                            @foreach ($copyOptions as $copy)
                                                <option value="{{ $copy['id'] }}" @selected(old('book_copy_id') === $copy['id'])>{{ $copy['label'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('book_copy_id')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="condition">Kondisi</label>
                                        <select id="condition" name="condition" x-ref="condition" class="w-full">
                                            <option value=""></option>
                                            @foreach ($conditions as $condition)
                                                <option value="{{ $condition['value'] }}" @selected(old('condition') === $condition['value'])>{{ $condition['label'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('condition')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="book_value">Nilai Buku (Rp)</label>
                                        <input id="book_value" name="book_value" type="number" step="0.01" min="0" x-model="bookValue" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                        @error('book_value')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="reason">Alasan Item</label>
                                        <input id="reason" name="reason" type="text" x-model="reason" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Rusak berat / hilang">
                                        @error('reason')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                    <div class="lg:col-span-2">
                                        <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]" for="note">Catatan</label>
                                        <input id="note" name="note" type="text" x-model="note" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]" placeholder="Catatan item...">
                                        @error('note')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Tambah Item</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @else
                    <div class="rounded-xl border border-[#F0D9A8] bg-[#FFFAED] px-4 py-3 text-[11px] text-[#8a5a10]">Dokumen ini sudah dikunci. Item tidak dapat ditambah, diubah, atau dihapus.</div>
                @endif

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="border-b border-[#e5e5e5] px-4 py-3"><h3 class="text-[14px] font-semibold text-[#0f0f0f]">Item Penghapusan</h3></div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]"><tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Kondisi</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Nilai</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Alasan</th>
                                @if ($canEditItems)<th class="px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>@endif
                            </tr></thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @forelse ($items as $item)
                                    @php $copy = $item->bookCopy; @endphp
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5"><div class="font-medium text-[#0f0f0f]">{{ $copy?->inventory_number ?: '-' }}</div><div class="text-[11px] text-[#606060]">{{ $copy?->book?->title ?: '-' }}</div></td>
                                        <td class="px-4 py-2.5 text-[#606060]">{{ $item->condition ? (\App\Enums\CopyCondition::tryFrom($item->condition)?->label() ?? $item->condition) : '-' }}</td>
                                        <td class="px-4 py-2.5 text-[#606060]">{{ $item->book_value !== null ? 'Rp '.number_format((float) $item->book_value, 0, ',', '.') : '-' }}</td>
                                        <td class="px-4 py-2.5 text-[#606060]"><div>{{ $item->reason ?: '-' }}</div>@if($item->note)<div class="text-[10px] text-[#909090]">{{ $item->note }}</div>@endif</td>
                                        @if ($canEditItems)
                                            <td class="px-4 py-2.5"><div class="flex items-center justify-end gap-1.5">
                                                <button type="button" @click="openEdit('{{ $item->id }}')" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Edit</button>
                                                <button type="button" @click="openDelete('{{ $item->id }}')" class="inline-flex items-center rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">Hapus</button>
                                            </div></td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $canEditItems ? 5 : 4 }}" class="px-5 py-10 text-center text-[12px] text-[#606060]">Belum ada item penghapusan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div x-show="editOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="closeEdit()"></div>
                <div x-show="editOpen" x-transition x-ref="editModal" class="relative w-full max-w-lg rounded-2xl border border-[#e5e5e5] bg-white p-5 shadow-2xl">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Edit Item Penghapusan</h3>
                    <p class="mt-1 text-[11px] text-[#606060]" x-text="selected.label"></p>
                    <form class="mt-4 space-y-3" method="POST" :action="selected.update_url">
                        @csrf @method('PUT')
                        <input type="hidden" name="book_copy_id" :value="selected.book_copy_id">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]">Kondisi</label>
                            <select name="condition" x-ref="editCondition" class="w-full">
                                <option value=""></option>
                                @foreach ($conditions as $condition)
                                    <option value="{{ $condition['value'] }}">{{ $condition['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]">Nilai Buku (Rp)</label>
                            <input name="book_value" type="number" step="0.01" min="0" x-model="selected.book_value" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]">Alasan</label>
                            <input name="reason" type="text" x-model="selected.reason" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#0f0f0f]">Catatan</label>
                            <input name="note" type="text" x-model="selected.note" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="button" @click="closeEdit()" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="closeDelete()"></div>
                <div x-show="deleteOpen" x-transition class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus item?</h3>
                    <p class="mt-1 text-[12px] text-[#606060]">Item <span class="font-medium text-[#0f0f0f]" x-text="selected.label"></span> akan dihapus dari dokumen ini.</p>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="closeDelete()" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="selected.delete_url" method="POST">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button></form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
