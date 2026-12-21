<x-app-layout>
    <x-slot name="title">Detail Item Stok Opname</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $copy = $item->bookCopy;
            $expectedLocation = $item->expected_location ? (\App\Enums\CopyLocation::tryFrom($item->expected_location)?->label() ?? $item->expected_location) : '-';
            $foundLocation = $item->found_location ? (\App\Enums\CopyLocation::tryFrom($item->found_location)?->label() ?? $item->found_location) : '-';
            $expectedCondition = $item->expected_condition ? (\App\Enums\CopyCondition::tryFrom($item->expected_condition)?->label() ?? $item->expected_condition) : '-';
            $foundCondition = $item->found_condition ? (\App\Enums\CopyCondition::tryFrom($item->found_condition)?->label() ?? $item->found_condition) : '-';
            $checked = $item->found_location !== null || $item->found_condition !== null;
            $status = $item->is_matched ? 'Sesuai' : ($checked ? 'Selisih' : 'Belum dicek');
            $statusClass = $item->is_matched ? 'bg-[#E7F5F0] text-[#23866F]' : ($checked ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#f2f2f2] text-[#606060]');
        @endphp
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Item Stok Opname</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $copy?->book?->title ?: 'Detail Item Stok Opname' }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">{{ $item->stocktake?->code ?: '-' }} · {{ $copy?->inventory_number ?: '-' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('stocktake-items.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
                <a href="{{ route('stocktake-items.edit', $item) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Edit</a>
            </div>
        </div>

        <div class="w-full space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Hasil Pemeriksaan</h3>
                    <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $statusClass }}">{{ $status }}</span>
                </div>
                <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-3 text-[12px] sm:grid-cols-2 lg:grid-cols-4">
                    <div><p class="text-[11px] text-[#606060]">Sesi</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->stocktake?->code ?: '-' }} — {{ $item->stocktake?->title ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Eksemplar</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->inventory_number ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Judul Buku</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->book?->title ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Rak</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->shelf?->code ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Lokasi Ekspektasi</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $expectedLocation }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Lokasi Ditemukan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $foundLocation }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Kondisi Ekspektasi</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $expectedCondition }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Kondisi Ditemukan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $foundCondition }}</p></div>
                </div>
                @if ($item->note)
                    <div class="mt-3 border-t border-[#efefef] pt-3">
                        <p class="text-[11px] text-[#606060]">Catatan</p>
                        <p class="mt-0.5 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $item->note }}</p>
                    </div>
                @endif
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
