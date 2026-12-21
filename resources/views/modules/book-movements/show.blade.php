<x-app-layout>
    <x-slot name="title">Detail Pergerakan Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $copy = $movement->bookCopy;
            $type = str($movement->movement_type?->value ?? '-')->replace('_', ' ')->title()->toString();
        @endphp
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]"><a href="{{ route('book-movements.index') }}" class="hover:text-[#C9402F] hover:underline">Pergerakan Buku</a> / Detail</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Detail Pergerakan</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Riwayat mutasi tercatat otomatis dari transaksi.</p>
            </div>
            <a href="{{ route('book-movements.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
        </div>

        <div class="w-full space-y-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <h3 class="mb-3 text-[13px] font-semibold text-[#0f0f0f]">Informasi Pergerakan</h3>
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div><dt class="text-[11px] font-medium text-[#606060]">Waktu</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->occurred_at?->translatedFormat('d M Y H.i') ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Jenis</dt><dd class="mt-1"><span class="inline-flex rounded-md bg-[#f2f2f2] px-2 py-0.5 text-[10px] font-medium text-[#606060]">{{ $type }}</span></dd></div>
                    <div class="sm:col-span-2"><dt class="text-[11px] font-medium text-[#606060]">Eksemplar</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ trim(implode(' — ', array_filter([$copy?->inventory_number, $copy?->book?->title]))) ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Lokasi Asal</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->from_location ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Lokasi Tujuan</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->to_location ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Kondisi Asal</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->from_condition ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Kondisi Tujuan</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->to_condition ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Petugas</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->user?->name ?: '-' }}</dd></div>
                    <div><dt class="text-[11px] font-medium text-[#606060]">Referensi Peminjaman</dt><dd class="mt-1 text-[12px] text-[#0f0f0f]">{{ $movement->loanItem?->loan?->loan_no ?: '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-[11px] font-medium text-[#606060]">Catatan</dt><dd class="mt-1 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $movement->notes ?: '-' }}</dd></div>
                </dl>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
