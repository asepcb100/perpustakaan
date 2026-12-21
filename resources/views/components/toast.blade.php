@php
    $toasts = collect();
    if (session('success')) {
        $toasts->push(['type' => 'success', 'message' => session('success')]);
    }
    if (session('error')) {
        $toasts->push(['type' => 'error', 'message' => session('error')]);
    }
    if (session('status')) {
        $toasts->push(['type' => 'success', 'message' => session('status')]);
    }
@endphp

@if ($toasts->isNotEmpty())
    <div class="fixed top-16 right-4 z-[95] flex w-[min(92vw,360px)] flex-col gap-2">
        @foreach ($toasts as $toast)
            @php
                $isSuccess = $toast['type'] === 'success';
                $accent = $isSuccess ? '#23866F' : '#C9402F';
                $tint = $isSuccess ? '#E8F6F1' : '#FDEFEC';
            @endphp
            <div x-data="{ show: false }"
                 x-init="$nextTick(() => show = true); setTimeout(() => show = false, 4200)"
                 x-show="show"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 translate-x-8"
                 class="relative overflow-hidden rounded-xl bg-white border border-[#e5e5e5] shadow-[0_12px_32px_rgba(15,23,42,0.16)] pl-4 pr-3 py-3 flex items-start gap-3"
                 role="status" aria-live="polite">
                <span class="absolute inset-y-0 left-0 w-1" style="background: {{ $accent }}"></span>
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full" style="background: {{ $tint }}; color: {{ $accent }}">
                    @if ($isSuccess)
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    @endif
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-[12px] font-semibold text-[#0f0f0f]">{{ $isSuccess ? 'Berhasil' : 'Gagal' }}</p>
                    <p class="mt-0.5 text-[12px] leading-snug text-[#606060]">{{ $toast['message'] }}</p>
                </div>
                <button type="button" @click="show = false" class="shrink-0 rounded-full p-1 text-[#909090] hover:bg-[#f2f2f2] hover:text-[#0f0f0f]" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
