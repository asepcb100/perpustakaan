<x-app-layout>
    <x-slot name="title">Detail Item Penghapusan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php $copy = $item->bookCopy; @endphp
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Item Penghapusan</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $copy?->book?->title ?: 'Detail Item Penghapusan' }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">{{ $item->writeOff?->document_number ?: '-' }} · {{ $copy?->inventory_number ?: '-' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('book-write-off-items.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
                <a href="{{ route('book-write-off-items.edit', $item) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Edit</a>
            </div>
        </div>
        <div class="w-full">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Detail Item</h3>
                <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-3 text-[12px] sm:grid-cols-2 lg:grid-cols-4">
                    <div><p class="text-[11px] text-[#606060]">Dokumen</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->writeOff?->document_number ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Eksemplar</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->inventory_number ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Judul Buku</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->book?->title ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Rak</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $copy?->shelf?->code ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Kondisi</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->condition ? (\App\Enums\CopyCondition::tryFrom($item->condition)?->label() ?? $item->condition) : '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Nilai Buku</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->book_value !== null ? 'Rp '.number_format((float) $item->book_value, 0, ',', '.') : '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Alasan</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->reason ?: '-' }}</p></div>
                    <div><p class="text-[11px] text-[#606060]">Status Dokumen</p><p class="mt-0.5 font-medium text-[#0f0f0f]">{{ $item->writeOff?->status?->label() ?: '-' }}</p></div>
                </div>
                @if ($item->note)
                    <div class="mt-3 border-t border-[#efefef] pt-3"><p class="text-[11px] text-[#606060]">Catatan</p><p class="mt-0.5 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $item->note }}</p></div>
                @endif
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
