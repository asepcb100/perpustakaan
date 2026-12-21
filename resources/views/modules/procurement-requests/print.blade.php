<x-app-layout>
    <x-slot name="title">Cetak - {{ $procurementRequest->number }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Permintaan Pengadaan</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Cetak Pengajuan</h1>
                <p class="mt-1 text-[12px] text-[#606060]">
                    <span class="font-mono">{{ $procurementRequest->number }}</span>
                    <span>&middot;</span>
                    <span>{{ $procurementRequest->title }}</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('procurement-requests.show', $procurementRequest) }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <button type="button" onclick="document.getElementById('proc-print-frame').contentWindow.print()" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                    Cetak
                </button>
                <a href="{{ route('procurement-requests.print-document', $procurementRequest) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v2h16v-2"/></svg>
                    Unduh PDF
                </a>
            </div>
        </div>

        <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                <div>
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Preview Dokumen (A4)</h3>
                    <p class="text-[11px] text-[#606060]">Pratinjau pengajuan pengadaan. Tombol "Unduh PDF" membuka dokumen lalu pilih <span class="font-medium">Save as PDF</span>.</p>
                </div>
                <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">A4 Potret</span>
            </div>
            <div class="overflow-auto bg-[#525659] p-3 sm:p-6">
                <div class="mx-auto w-full max-w-[210mm] bg-white shadow-lg">
                    <iframe id="proc-print-frame" src="{{ route('procurement-requests.print-document', $procurementRequest) }}?embed=1" class="w-full border-0 bg-white" style="height: 1123px;" title="Preview cetak pengadaan" onload="try{var d=this.contentDocument||this.contentWindow.document; this.style.height=Math.max(d.body.scrollHeight, d.documentElement.scrollHeight, 1123)+'px';}catch(e){}"></iframe>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
