@extends('layouts.member')

@section('content')
@php
    $box = 'rounded-2xl bg-white shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100 overflow-hidden';
@endphp

<div
    x-data="{
        isFullscreen: false,
        toggleFullscreen() {
            const el = this.$refs.readerContainer;
            if (!document.fullscreenElement) {
                el.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        }
    }"
    @fullscreenchange.window="isFullscreen = !!document.fullscreenElement"
    class="px-3 sm:px-6 py-3 sm:py-5 space-y-3"
>
    {{-- Toolbar Atas yang Rapi di Mobile & Desktop --}}
    <div class="rounded-2xl bg-white p-3 sm:px-4 sm:py-3 shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a
                href="{{ route('member.books.show', $book->id) }}"
                class="shrink-0 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200/80 text-slate-600 flex items-center justify-center transition"
                title="Kembali ke Detail Buku"
                aria-label="Kembali ke Detail Buku"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0 flex-1">
                <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">{{ $book->title }}</h1>
                <div class="flex items-center gap-2 text-[11px] text-slate-500">
                    <span class="truncate">{{ $book->author ?: 'Penulis tidak diketahui' }}</span>
                    <span class="hidden sm:inline w-1 h-1 rounded-full bg-slate-300"></span>
                    <span class="hidden sm:inline font-medium text-blue-600">{{ $book->category?->name ?? 'Umum' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:flex items-center gap-2 shrink-0 w-full sm:w-auto">
            <button
                type="button"
                @click="toggleFullscreen()"
                class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-full bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-semibold transition"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                </svg>
                <span x-text="isFullscreen ? 'Keluar' : 'Layar Penuh'">Layar Penuh</span>
            </button>

            <a
                href="{{ $book->file_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-semibold shadow-sm hover:opacity-95 transition"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                <span>Tab Baru</span>
            </a>
        </div>
    </div>

    {{-- Container PDF Preview 100% (Menggunakan PDF.js) --}}
    <section
        x-ref="readerContainer"
        class="{{ $box }} w-full flex flex-col bg-slate-200/80"
        :class="isFullscreen ? 'rounded-none ring-0 h-screen' : 'h-[calc(100vh-17rem)] sm:h-[calc(100vh-11rem)] min-h-[460px]'"
    >
        {{-- Status Loading / Error --}}
        <div id="pdf-status" class="flex-1 flex flex-col items-center justify-center p-6 text-center text-xs text-slate-500 gap-2">
            <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <span>Memuat halaman buku...</span>
        </div>

        {{-- Tempat Render Halaman PDF --}}
        <div id="pdf-pages" class="hidden flex-1 overflow-y-auto p-2 sm:p-4 space-y-3"></div>
    </section>

    <p class="text-center text-[11px] text-slate-400">
        Jika pratinjau belum muncul di perangkat Anda, gunakan tombol <strong>Tab Baru</strong>.
    </p>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    (function () {
        const url = @js($book->file_url);
        const container = document.getElementById('pdf-pages');
        const statusEl = document.getElementById('pdf-status');

        if (!window.pdfjsLib || !url) {
            statusEl.innerHTML = '<span>Pratinjau tidak tersedia. Silakan gunakan tombol <strong>Tab Baru</strong>.</span>';
            return;
        }

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        pdfjsLib.getDocument(url).promise.then(async (pdf) => {
            statusEl.classList.add('hidden');
            container.classList.remove('hidden');

            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                const page = await pdf.getPage(pageNum);
                const baseViewport = page.getViewport({ scale: 1 });
                const wrapperWidth = container.clientWidth - 16; // minus padding
                const scale = Math.max(1, (wrapperWidth / baseViewport.width) * (window.devicePixelRatio || 1));
                const viewport = page.getViewport({ scale });

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                canvas.className = 'w-full h-auto block rounded-lg shadow-md bg-white mx-auto';

                container.appendChild(canvas);
                await page.render({ canvasContext: ctx, viewport }).promise;
            }
        }).catch(() => {
            statusEl.innerHTML = '<span>Gagal memuat pratinjau PDF. Silakan klik tombol <strong>Tab Baru</strong> untuk membuka buku.</span>';
        });
    })();
</script>
@endpush