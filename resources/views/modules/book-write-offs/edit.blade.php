<x-app-layout>
    <x-slot name="title">Edit Penghapusan Buku</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Penghapusan Buku</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Edit Penghapusan Buku</h1>
                <p class="mt-1 text-[12px] text-[#606060]">{{ $writeOff->document_number }}</p>
            </div>
            <a href="{{ route('book-write-offs.show', $writeOff) }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Kembali</a>
        </div>
        <div class="w-full">@include('modules.book-write-offs._form', ['action' => route('book-write-offs.update', $writeOff), 'method' => 'PUT'])</div>
    </x-app-shell>
</x-app-layout>
