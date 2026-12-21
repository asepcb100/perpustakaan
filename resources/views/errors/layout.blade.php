@php
    $school = null;
    $schoolName = config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'Perpustakaan';
    $schoolLogo = null;
    $faviconUrl = null;

    try {
        $school = \App\Models\SchoolProfile::query()->first();
        if ($school) {
            $schoolName = $school->name ?: $schoolName;
            $logo = $school->logo_path;
            if (! empty($logo)) {
                if (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])) {
                    $schoolLogo = $logo;
                } elseif (\Illuminate\Support\Str::startsWith($logo, ['storage/', 'assets/', 'images/'])) {
                    $schoolLogo = asset($logo);
                } else {
                    $schoolLogo = asset('storage/'.preg_replace('#^public/#', '', $logo));
                }
                $faviconUrl = $schoolLogo;
                if ($school->updated_at && ! str_contains($schoolLogo, '?')) {
                    $faviconUrl .= '?v='.$school->updated_at->timestamp;
                }
            }
        }
    } catch (\Throwable $e) {
        // Tetap aman saat terjadi error koneksi database
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Terjadi Kesalahan') - {{ $schoolName }}</title>

    @if ($schoolLogo)
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="data:,">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        /* Animasi orang mengangguk pelan saat membaca */
        @keyframes headBob {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(2px) rotate(-2deg); }
        }
        /* Animasi halaman buku membalik */
        @keyframes pageFlip {
            0%, 20% { transform: scaleX(1) skewY(0deg); opacity: 1; }
            50% { transform: scaleX(0.15) skewY(-8deg); opacity: 0.7; }
            80%, 100% { transform: scaleX(1) skewY(0deg); opacity: 1; }
        }
        /* Animasi bintang/sparkle melayang */
        @keyframes floatSpark {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.5; }
            50% { transform: translateY(-6px) scale(1.15); opacity: 1; }
        }
        /* Animasi seluruh ilustrasi naik-turun lembut */
        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        .anim-float { animation: gentleFloat 4s ease-in-out infinite; }
        .anim-head { transform-origin: 90px 58px; animation: headBob 3.2s ease-in-out infinite; }
        .anim-page { transform-origin: 90px 104px; animation: pageFlip 2.8s ease-in-out infinite; }
        .anim-spark-1 { animation: floatSpark 2.6s ease-in-out infinite; }
        .anim-spark-2 { animation: floatSpark 3.1s ease-in-out infinite 0.7s; }
        .anim-spark-3 { animation: floatSpark 2.8s ease-in-out infinite 1.3s; }

        @media (prefers-reduced-motion: reduce) {
            .anim-float, .anim-head, .anim-page, .anim-spark-1, .anim-spark-2, .anim-spark-3 {
                animation: none;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAFAF8] text-slate-800 antialiased flex flex-col items-center justify-center px-4 py-8 sm:py-12 relative overflow-x-hidden selection:bg-[#1E3A5F] selection:text-white">

    <!-- Background logo berulang (sama seperti halaman login admin) -->
    @if ($schoolLogo)
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -inset-[20%] opacity-[0.14] -rotate-12"
                 style="background-image: url('{{ $schoolLogo }}'); background-size: 96px 96px; background-repeat: repeat; background-position: center;">
            </div>
        </div>
    @else
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] opacity-40" aria-hidden="true"></div>
    @endif
    <div class="pointer-events-none fixed -top-32 left-1/2 -translate-x-1/2 w-[560px] h-[320px] rounded-full bg-blue-100/60 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-lg">
        <!-- Kartu Utama -->
        <div class="rounded-3xl bg-white border border-slate-200/90 shadow-[0_18px_40px_rgba(15,23,42,0.08)] overflow-hidden">
            <!-- Header Kartu Bernuansa Navy -->
            <div class="bg-[#1E3A5F] px-5 sm:px-8 py-4 sm:py-5 text-white relative overflow-hidden">
                <div class="pointer-events-none absolute -right-10 -top-10 w-36 h-36 rounded-full bg-sky-400/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($schoolLogo)
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white p-1 shrink-0 shadow-sm flex items-center justify-center">
                                <img src="{{ $schoolLogo }}" alt="Logo {{ $schoolName }}" class="w-full h-full object-contain">
                            </div>
                        @else
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 border border-white/20 shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5 text-sky-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] text-blue-200">Sistem Inventaris Buku</p>
                            <p class="text-sm sm:text-base font-extrabold tracking-tight truncate">{{ $schoolName }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-bold text-white tabular-nums">
                        Error @yield('code', '500')
                    </span>
                </div>
            </div>

            <!-- Body Konten -->
            <div class="px-5 py-7 sm:px-10 sm:py-9 text-center">
                <!-- Animasi SVG: Orang Sedang Membaca Buku -->
                <div class="mx-auto w-32 h-28 sm:w-40 sm:h-32 flex items-center justify-center">
                    <svg viewBox="0 0 180 140" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full anim-float" aria-hidden="true">
                        <circle cx="90" cy="76" r="52" fill="#EFF6FF" />

                        <g class="anim-spark-1" fill="#F59E0B">
                            <path d="M42 42l2 5.5 5.5 2-5.5 2-2 5.5-2-5.5-5.5-2 5.5-2 2-5.5z" />
                        </g>
                        <g class="anim-spark-2" fill="#3B82F6">
                            <circle cx="138" cy="46" r="3.5" />
                        </g>
                        <g class="anim-spark-3" fill="#10B981">
                            <path d="M136 74l1.5 4 4 1.5-4 1.5-1.5 4-1.5-4-4-1.5 4-1.5 1.5-4z" />
                        </g>

                        <!-- Badan / Bahu -->
                        <path d="M58 112c0-18 14-30 32-30s32 12 32 30v4H58v-4z" fill="#1E3A5F" />
                        <path d="M80 82l10 10 10-10" stroke="#93C5FD" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

                        <!-- Kepala -->
                        <g class="anim-head">
                            <circle cx="90" cy="54" r="19" fill="#0F172A" />
                            <circle cx="90" cy="57" r="15" fill="#FDE68A" />
                            <path d="M74 52c2-9 9-14 17-14 7 0 13 4 15 11-5-3-10-4-16-4s-11 2-16 7z" fill="#0F172A" />
                            <circle cx="84" cy="58" r="4.5" stroke="#1E3A5F" stroke-width="1.8" fill="#FFFFFF" fill-opacity="0.45" />
                            <circle cx="96" cy="58" r="4.5" stroke="#1E3A5F" stroke-width="1.8" fill="#FFFFFF" fill-opacity="0.45" />
                            <line x1="88.5" y1="58" x2="91.5" y2="58" stroke="#1E3A5F" stroke-width="1.8" />
                            <path d="M86 66c2.5 2 5.5 2 8 0" stroke="#92400E" stroke-width="1.6" stroke-linecap="round" />
                        </g>

                        <!-- Buku Terbuka -->
                        <g>
                            <path d="M44 100c14-4 32-3 46 4 14-7 32-8 46-4l-4 18c-13-4-29-3-42 3-13-6-29-7-42-3l-4-18z" fill="#2563EB" />
                            <path d="M48 97c13-3 29-2 42 5v15c-13-6-29-7-42-4V97z" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.5" />
                            <path d="M132 97c-13-3-29-2-42 5v15c13-6 29-7 42-4V97z" fill="#F8FAFC" stroke="#CBD5E1" stroke-width="1.5" />
                            <line x1="56" y1="103" x2="80" y2="105" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />
                            <line x1="56" y1="108" x2="78" y2="110" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />
                            <line x1="100" y1="105" x2="124" y2="103" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />
                            <line x1="102" y1="110" x2="124" y2="108" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />
                            <path class="anim-page" d="M90 102c11-7 25-8 38-5v14c-13-3-27-2-38 4v-13z" fill="#EFF6FF" stroke="#93C5FD" stroke-width="1.2" />
                        </g>

                        <circle cx="50" cy="108" r="5" fill="#FDE68A" stroke="#F59E0B" stroke-width="1" />
                        <circle cx="130" cy="108" r="5" fill="#FDE68A" stroke="#F59E0B" stroke-width="1" />
                        <line x1="34" y1="122" x2="146" y2="122" stroke="#CBD5E1" stroke-width="3" stroke-linecap="round" />
                    </svg>
                </div>

                <p class="mt-2 text-5xl sm:text-6xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-br from-[#1E3A5F] to-[#2563EB] leading-none tabular-nums">
                    @yield('code', '500')
                </p>

                <h1 class="mt-3 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    @yield('heading', 'Terjadi Kesalahan')
                </h1>

                <p class="mt-2.5 text-xs sm:text-sm text-slate-600 leading-relaxed max-w-sm mx-auto">
                    @yield('message', 'Maaf, halaman yang Anda minta tidak dapat ditampilkan saat ini.')
                </p>

                <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-2.5 sm:gap-3">
                    @yield('actions')
                </div>
            </div>
        </div>

        <!-- Copyright dengan pill background agar tetap terbaca jelas di atas watermark -->
        <div class="mt-5 text-center">
            <p class="inline-block rounded-full bg-white/80 backdrop-blur-sm border border-slate-200/70 px-4 py-1.5 text-[11px] text-slate-500 shadow-sm">
                &copy; {{ date('Y') }} {{ $schoolName }} &bull; Developed by
                <a href="https://barakadigital.my.id/" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#2563EB] hover:underline">Baraka Digital</a>
            </p>
        </div>
    </div>
</body>
</html>