@extends('layouts.landing')

@section('content')
@php
    $isMemberLoggedIn = auth('member')->check() || auth()->check();
    $fileUrl = $book['file_url'] ?? null;
@endphp

<!-- ===================================================================== -->
<!-- 1. HEADER & PEMBACA PDF (SELARAS DENGAN HALAMAN SHOW)                 -->
<!-- ===================================================================== -->
<section class="bg-[#FAFAF8] border-b border-slate-200/80 py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <!-- Breadcrumb -->
        <nav class="text-xs text-slate-500 mb-5 flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
            <a href="{{ route('landing-page.index') }}" class="hover:text-[#1E3A5F] transition">Home</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('landing-page.catalog') }}" class="hover:text-[#1E3A5F] transition">Katalog</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('landing-page.show', $book['id']) }}" class="hover:text-[#1E3A5F] transition truncate max-w-[160px] sm:max-w-xs">{{ $book['title'] }}</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <span class="text-slate-900 font-semibold">Baca PDF</span>
        </nav>

        <!-- Bar Info Buku + Aksi -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-sm mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-4 min-w-0">
                <a href="{{ route('landing-page.show', $book['id']) }}"
                   class="shrink-0 w-10 h-10 rounded-xl bg-[#FAFAF8] hover:bg-slate-100 border border-slate-200 text-slate-600 hover:text-[#1E3A5F] flex items-center justify-center transition"
                   title="Kembali ke detail buku" aria-label="Kembali ke detail buku">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-[#2563EB] border border-blue-200/70">
                            Pembaca PDF
                        </span>
                        @if (!empty($book['category']))
                            <span class="text-[11px] font-medium text-slate-500">{{ $book['category'] }}</span>
                        @endif
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-snug truncate">
                        {{ $book['title'] }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                        Oleh <span class="font-semibold text-slate-700">{{ $book['author'] }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if ($isMemberLoggedIn && !empty($fileUrl))
                    <a href="{{ $fileUrl }}" download
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:border-[#1E3A5F] hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Unduh PDF
                    </a>
                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-bold shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                        Tab Baru
                    </a>
                @elseif (!$isMemberLoggedIn)
                    <a href="{{ route('member.register') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-bold shadow-sm transition">
                        Daftar Anggota
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                        Masuk
                    </a>
                @endif
            </div>
        </div>

        <!-- Card Pembaca PDF -->
        <div id="reader-shell" class="rounded-3xl bg-white border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
            <!-- Toolbar Kontrol PDF -->
            <div class="shrink-0 bg-[#FAFAF8] border-b border-slate-200/90 px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-1">
                    <button type="button" id="zoom-out" class="w-8 h-8 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 flex items-center justify-center transition cursor-pointer" aria-label="Perkecil">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" /></svg>
                    </button>
                    <span id="zoom-label" class="min-w-[48px] text-center text-xs font-bold text-slate-700 tabular-nums">125%</span>
                    <button type="button" id="zoom-in" class="w-8 h-8 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 flex items-center justify-center transition cursor-pointer" aria-label="Perbesar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" /></svg>
                    </button>
                    <button type="button" id="zoom-reset" class="ml-1 h-8 px-2.5 rounded-lg text-[11px] font-semibold text-slate-500 hover:bg-white hover:text-slate-700 transition cursor-pointer">Reset</button>
                </div>

                <div class="flex items-center gap-2.5">
                    <span id="page-info" class="text-[11px] font-bold text-slate-600 bg-white border border-slate-200 px-2.5 py-1 rounded-lg tabular-nums">1 / 1</span>
                    <button type="button" id="fullscreen-btn" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-semibold transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                        <span id="fullscreen-label">Layar Penuh</span>
                    </button>
                </div>
            </div>

            <!-- Area Canvas PDF -->
            <div class="relative w-full h-[72vh] min-h-[520px] bg-slate-100/90 flex flex-col">
                <div id="pdf-status" class="flex-1 flex flex-col items-center justify-center gap-3 p-8 text-center text-sm text-slate-500">
                    <svg class="w-7 h-7 animate-spin text-[#2563EB]" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memuat dokumen PDF...</span>
                </div>

                <div id="pdf-viewport"
                     class="hidden flex-1 min-h-0 overflow-y-auto p-4 sm:p-6 space-y-5 {{ !$isMemberLoggedIn ? 'blur-md select-none pointer-events-none overflow-hidden' : '' }}">
                </div>

                <!-- Overlay Kunci + Link Register jika belum login -->
                @if (!$isMemberLoggedIn)
                    <div class="absolute inset-0 z-20 flex items-center justify-center p-4 bg-slate-900/20 backdrop-blur-[2px]">
                        <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200/90 p-7 sm:p-8 text-center shadow-[0_24px_60px_rgba(15,23,42,0.18)]">
                            <!-- Icon SVG Kunci -->
                            <div class="mx-auto w-14 h-14 rounded-2xl bg-[#1E3A5F] text-white flex items-center justify-center shadow-md">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>

                            <h2 class="mt-5 text-xl font-extrabold text-slate-900 tracking-tight">
                                Konten Khusus Anggota
                            </h2>
                            <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Silakan daftar atau masuk sebagai anggota perpustakaan untuk membaca buku <strong>{{ $book['title'] }}</strong> secara penuh.
                            </p>

                            <div class="mt-6 flex flex-col gap-2.5">
                                <a href="{{ route('member.register') }}"
                                   class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-sm font-bold shadow-sm transition">
                                    Daftar Anggota Baru
                                </a>
                                <a href="{{ route('login') }}"
                                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                                    Sudah Punya Akun? Masuk
                                </a>
                            </div>

                            <a href="{{ route('landing-page.show', $book['id']) }}"
                               class="mt-4 inline-block text-xs font-semibold text-slate-500 hover:text-[#2563EB] hover:underline">
                                &larr; Kembali ke detail buku
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    #pdf-viewport::-webkit-scrollbar { width: 10px; }
    #pdf-viewport::-webkit-scrollbar-track { background: #f1f5f9; }
    #pdf-viewport::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    #pdf-viewport::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    (function () {
        const url = @js($fileUrl);
        const isLoggedIn = @js($isMemberLoggedIn);
        const statusEl = document.getElementById('pdf-status');
        const viewportEl = document.getElementById('pdf-viewport');
        const pageInfo = document.getElementById('page-info');
        const zoomLabel = document.getElementById('zoom-label');
        const shell = document.getElementById('reader-shell');
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const fullscreenLabel = document.getElementById('fullscreen-label');

        let pdf = null;
        let zoom = 1.25;
        const MIN_ZOOM = 0.6;
        const MAX_ZOOM = 2.5;

        function showError(message) {
            statusEl.classList.remove('hidden');
            viewportEl.classList.add('hidden');
            statusEl.innerHTML = '<div class="max-w-md space-y-3"><p class="font-semibold text-slate-700">Pratinjau tidak dapat ditampilkan</p><p class="text-xs leading-relaxed">' + message + '</p><a href="' + url + '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-semibold">Buka PDF di Tab Baru</a></div>';
        }

        function updatePageInfo() {
            if (!pdf) return;
            const canvases = Array.from(viewportEl.querySelectorAll('canvas'));
            if (!canvases.length) return;
            const middle = viewportEl.scrollTop + viewportEl.clientHeight / 2;
            let active = 0;
            let best = Infinity;
            canvases.forEach((canvas, index) => {
                const center = canvas.offsetTop + canvas.offsetHeight / 2;
                const distance = Math.abs(center - middle);
                if (distance < best) {
                    best = distance;
                    active = index;
                }
            });
            pageInfo.textContent = (active + 1) + ' / ' + pdf.numPages;
        }

        async function render() {
            if (!pdf) return;
            statusEl.classList.add('hidden');
            viewportEl.classList.remove('hidden');
            viewportEl.innerHTML = '';

            const availableWidth = Math.max(300, viewportEl.clientWidth - 32);
            const outputScale = window.devicePixelRatio || 1;
            const totalToRender = isLoggedIn ? pdf.numPages : Math.min(1, pdf.numPages);

            for (let pageNum = 1; pageNum <= totalToRender; pageNum++) {
                const page = await pdf.getPage(pageNum);
                const base = page.getViewport({ scale: 1 });
                const scale = Math.min(MAX_ZOOM, Math.max(MIN_ZOOM, (availableWidth / base.width) * zoom));
                const view = page.getViewport({ scale });

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.width = Math.floor(view.width * outputScale);
                canvas.height = Math.floor(view.height * outputScale);
                canvas.style.width = Math.floor(view.width) + 'px';
                canvas.style.height = Math.floor(view.height) + 'px';
                canvas.className = 'block mx-auto bg-white rounded-xl shadow-md border border-slate-200/80';

                context.scale(outputScale, outputScale);
                viewportEl.appendChild(canvas);
                await page.render({ canvasContext: context, viewport: view }).promise;
            }

            pageInfo.textContent = '1 / ' + pdf.numPages;
        }

        function setZoom(next) {
            if (!isLoggedIn) return;
            zoom = Math.min(MAX_ZOOM, Math.max(MIN_ZOOM, Math.round(next * 100) / 100));
            zoomLabel.textContent = Math.round(zoom * 100) + '%';
            render().catch(() => showError('Gagal merender ulang halaman pada ukuran ini.'));
        }

        document.getElementById('zoom-out').addEventListener('click', () => setZoom(zoom - 0.25));
        document.getElementById('zoom-in').addEventListener('click', () => setZoom(zoom + 0.25));
        document.getElementById('zoom-reset').addEventListener('click', () => setZoom(1.25));
        viewportEl.addEventListener('scroll', updatePageInfo, { passive: true });

        fullscreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                shell.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        });
        document.addEventListener('fullscreenchange', () => {
            const active = !!document.fullscreenElement;
            fullscreenLabel.textContent = active ? 'Keluar' : 'Layar Penuh';
            if (pdf) render().catch(() => {});
        });

        if (!window.pdfjsLib || !url) {
            showError('Pembaca PDF tidak tersedia. Silakan unduh atau buka dokumen langsung.');
            return;
        }

        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        pdfjsLib.getDocument(url).promise.then(async (doc) => {
            pdf = doc;
            await render();
        }).catch(() => {
            showError('Dokumen tidak dapat dimuat oleh pembaca. Mungkin tautan berbeda domain atau tidak mengizinkan pratinjau.');
        });
    })();
</script>
@endsection