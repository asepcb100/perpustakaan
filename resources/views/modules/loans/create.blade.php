<x-app-layout>
    <x-slot name="title">Tambah Peminjaman</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]"><a href="{{ route('loans.index') }}" class="hover:text-[#C9402F] hover:underline">Peminjaman</a> / Tambah</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Tambah Peminjaman</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Buat transaksi peminjaman baru.</p>
            </div>
            <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
        </div>
        <div class="w-full">
            @include('modules.loans._form', ['action' => route('loans.store'), 'method' => 'POST'])
        </div>
    </x-app-shell>
</x-app-layout>
