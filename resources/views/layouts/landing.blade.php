<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @php
        $appNameLanding = config('app.name');
        $libraryNameLanding = ($appNameLanding && $appNameLanding !== 'Laravel') ? $appNameLanding : 'Perpustakaan';
        $schoolLanding = \App\Models\SchoolProfile::query()->first();
        $schoolNameLanding = $schoolLanding?->name ?: $libraryNameLanding;
        $logoLanding = $schoolLanding?->logo_path;
        $schoolLogoLanding = null;
        $faviconLandingUrl = null;
        if (! empty($logoLanding)) {
            if (\Illuminate\Support\Str::startsWith($logoLanding, ['http://', 'https://', '/'])) {
                $schoolLogoLanding = $logoLanding;
            } elseif (\Illuminate\Support\Str::startsWith($logoLanding, ['storage/', 'assets/', 'images/'])) {
                $schoolLogoLanding = asset($logoLanding);
            } else {
                $schoolLogoLanding = asset('storage/'.preg_replace('#^public/#', '', $logoLanding));
            }
            $faviconLandingUrl = $schoolLogoLanding;
            if ($schoolLanding && $schoolLanding->updated_at && ! str_contains($schoolLogoLanding, '?')) {
                $faviconLandingUrl .= '?v='.$schoolLanding->updated_at->timestamp;
            }
        }

        $metaSystemLanding = 'Sistem Inventaris Buku';
        $pageTitleLanding = $title ?? null;

        if ($pageTitleLanding) {
            $metaTitleLanding = $schoolNameLanding
                ? $pageTitleLanding . ' - ' . $schoolNameLanding
                : $pageTitleLanding . ' - ' . $metaSystemLanding;
        } else {
            $metaTitleLanding = $schoolNameLanding
                ? $schoolNameLanding . ' - ' . $metaSystemLanding
                : $metaSystemLanding;
        }

        // Gunakan deskripsi khusus dari controller (mis. detail buku) jika tersedia
        $metaDescriptionLanding = ! empty($metaDescription)
            ? $metaDescription
            : 'Sistem Inventaris Buku untuk katalog dan informasi peminjaman' . ($schoolNameLanding ? ' - ' . $schoolNameLanding : '.');

        // Gunakan gambar khusus dari controller (mis. cover buku) jika tersedia
        $rawMetaImage = ! empty($metaImage) ? $metaImage : $schoolLogoLanding;
        $metaImageLanding = null;
        if (! empty($rawMetaImage)) {
            $metaImageLanding = \Illuminate\Support\Str::startsWith($rawMetaImage, ['http://', 'https://'])
                ? $rawMetaImage
                : url($rawMetaImage);
        }
        $metaImageAltLanding = ! empty($metaImageAlt) ? $metaImageAlt : 'Logo ' . $schoolNameLanding;
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescriptionLanding }}">
    <title>{{ $metaTitleLanding }}</title>

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $metaSystemLanding }}">
    <meta property="og:title" content="{{ $metaTitleLanding }}">
    <meta property="og:description" content="{{ $metaDescriptionLanding }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($metaImageLanding)
        <meta property="og:image" content="{{ $metaImageLanding }}">
        <meta property="og:image:alt" content="{{ $metaImageAltLanding }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitleLanding }}">
    <meta name="twitter:description" content="{{ $metaDescriptionLanding }}">
    @if ($metaImageLanding)
        <meta name="twitter:image" content="{{ $metaImageLanding }}">
    @endif
    @if ($faviconLandingUrl)
        <link rel="icon" href="{{ $faviconLandingUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconLandingUrl }}">
    @else
        <link rel="icon" href="data:,">
    @endif

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        sibi: {
                            blue: '#1E3A5F',
                            link: '#2563EB',
                            dark: '#0F172A',
                            sky: '#F8FAFC',
                            skySoft: '#FAFAF8',
                            card: '#FFFFFF',
                            gold: '#F59E0B',
                            goldHover: '#D97706',
                            peach: '#059669',
                            red: '#DC2626',
                            grayBadge: '#64748B',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#FAFAF8] text-slate-800 antialiased selection:bg-[#1E3A5F] selection:text-white flex flex-col min-h-screen"
      x-data="{ mobileMenuOpen: false, scrolled: false }"
      @scroll.window="scrolled = window.scrollY > 8">

    @include('partials.public.header', ['headerVariant' => $headerVariant ?? 'public'])

    <!-- ===================================================================== -->
    <!-- KONTEN HALAMAN                                                        -->
    <!-- ===================================================================== -->
    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.public.footer')

    <!-- Tombol Arrow Top mengambang di pojok kanan bawah -->
    <button type="button"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            x-show="scrolled"
            x-cloak
            x-transition.opacity
            aria-label="Kembali ke atas"
            class="fixed bottom-5 right-5 z-40 w-10 h-10 rounded-md bg-[#2563EB] hover:bg-blue-500 text-white flex items-center justify-center shadow-lg transition cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
        </svg>
    </button>

    @stack('scripts')
</body>
</html>