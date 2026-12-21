<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ isset($title) && trim((string) $title) !== '' ? trim((string) $title) . ' · SIMPUS' : config('app.name', 'SIMPUS Sekolah') }}</title>

        @php
            $school = \App\Models\SchoolProfile::query()->first();
            $logo = $school?->logo_path;
            $schoolLogo = null;
            $faviconUrl = null;

            if (! empty($logo)) {
                if (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])) {
                    $schoolLogo = $logo;
                } elseif (\Illuminate\Support\Str::startsWith($logo, ['storage/', 'assets/', 'images/'])) {
                    $schoolLogo = asset($logo);
                } else {
                    $path = preg_replace('#^public/#', '', $logo);
                    $schoolLogo = asset('storage/'.$path);
                }

                $faviconUrl = $schoolLogo;
                if ($school->updated_at && ! str_contains($schoolLogo, '?')) {
                    $faviconUrl .= '?v='.$school->updated_at->timestamp;
                }
            }
        @endphp

        @if ($schoolLogo)
            <link rel="icon" href="{{ $faviconUrl }}">
            <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
        @else
            <link rel="icon" href="data:,">
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak]{display:none!important}</style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#f3f4f6] text-[#0f0f0f]">
        @isset($header)
            <div class="min-h-screen bg-[#f3f4f6]">
                <header class="sticky top-0 z-40 bg-white border-b border-[#e5e5e5] shadow-sm">
                    <div class="relative h-14 px-4 flex items-center gap-3">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 shrink-0">
                            <div class="w-8 h-8 rounded-lg bg-[#fdf6f4] ring-1 ring-[#f3c9c2] text-[#C9402F] flex items-center justify-center overflow-hidden">
                                @if ($schoolLogo)
                                    <img src="{{ $schoolLogo }}" alt="Logo Sekolah" class="w-full h-full object-contain p-0.5">
                                @else
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                @endif
                            </div>
                            <div class="leading-tight">
                                <span class="block text-[11px] font-normal text-[#606060]">Sistem Informasi</span>
                                <span class="block text-[13px] sm:text-[14px] font-bold text-[#0f0f0f] tracking-tight">Perpustakaan Sekolah</span>
                            </div>
                        </a>
                        <div class="ml-auto flex items-center gap-3">
                            <a href="{{ route('dashboard') }}" class="text-[13px] text-[#606060] hover:text-[#0f0f0f]">Dashboard</a>
                            <div class="w-8 h-8 rounded-full bg-[#F5C46B] text-slate-900 text-sm font-bold flex items-center justify-center ring-2 ring-[#e5e5e5]">{{ strtoupper(substr(Auth::user()->name ?? 'U',0,1)) }}</div>
                        </div>
                    </div>
                    <div class="relative px-4 py-3 border-t border-[#efefef] bg-white">
                        {{ $header }}
                    </div>
                </header>
                <main>{{ $slot }}</main>
            </div>
        @else
            {{ $slot }}
        @endisset

        <x-toast />
        @stack('scripts')
    </body>
</html>