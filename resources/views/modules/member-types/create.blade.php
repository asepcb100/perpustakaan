<x-app-layout>
    <x-slot name="title">Tambah Jenis Anggota</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Jenis Anggota</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Tambah Jenis Anggota</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Buat aturan pinjam untuk jenis anggota baru.</p>
            </div>
            <a href="{{ route('member-types.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="max-w-3xl">
            @include('modules.member-types._form', [
                'action' => route('member-types.store'),
                'method' => 'POST',
            ])
        </div>
    </x-app-shell>
</x-app-layout>
