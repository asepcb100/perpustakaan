<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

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
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
            <a href="/" class="flex flex-col items-center text-center">
                @if ($schoolLogo)
                    <img src="{{ $schoolLogo }}" alt="Logo Sekolah" class="w-20 h-20 object-contain">
                @else
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                @endif
                <span class="mt-3 text-xs text-gray-500 dark:text-gray-400">Sistem Informasi</span>
                <span class="text-lg font-bold text-gray-900 dark:text-gray-100">Perpustakaan Sekolah</span>
            </a>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>