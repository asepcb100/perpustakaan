<x-app-layout>
    <x-slot name="title">Edit Pengaturan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Pengaturan &amp; Log</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Edit Pengaturan</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Memperbarui data parameter pengaturan.</p>
            </div>
            <a href="{{ route('library-settings.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="max-w-3xl">
            @include('modules.library-settings._form', [
                'action' => route('library-settings.update', $librarySetting->id),
                'method' => 'PUT',
                'librarySetting' => $librarySetting,
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </x-app-shell>
</x-app-layout>
