@php
    $appName = config('app.name');
    $libraryName = ($appName && $appName !== 'Laravel') ? $appName : 'Perpustakaan Sekolah';
    $school = \App\Models\SchoolProfile::query()->first();
    $schoolName = $school?->name ?: $libraryName;
    $logo = $school?->logo_path;
    $schoolLogo = null;
    $faviconUrl = null;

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
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $schoolName ? $schoolName . ' - ' : '' }}Masuk - Sistem Inventaris Buku</title>

    @php
        $metaSystem = 'Sistem Inventaris Buku';
        $metaTitle = $school?->name ? $metaSystem.' - '.$school->name : $metaSystem;
        $metaDescription = $metaSystem.($school?->name ? ' '.$school->name : '').' untuk mengelola katalog buku, peminjaman, pengembalian, dan kunjungan perpustakaan.';
        $metaImage = $schoolLogo ? url($schoolLogo) : null;
    @endphp

    <meta name="description" content="{{ $metaDescription }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $metaSystem }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">

    @if ($metaImage)
        <meta property="og:image" content="{{ $metaImage }}">
        <meta property="og:image:alt" content="Logo {{ $schoolName }}">
        <meta name="twitter:image" content="{{ $metaImage }}">
    @endif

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

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes float-y { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .float-a { animation: float-y 5s ease-in-out infinite; }
        .float-b { animation: float-y 6s ease-in-out infinite 1.2s; }
        @media (prefers-reduced-motion: reduce) { .float-a, .float-b { animation: none; } }
    </style>
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden bg-[#FAFAF8] text-slate-800 antialiased">

<div class="min-h-screen lg:h-screen grid grid-cols-1 lg:grid-cols-2">

    <!-- Panel Kiri: Clean Editorial Light + Ilustrasi -->
    <aside class="relative overflow-hidden bg-white border-b lg:border-b-0 lg:border-r border-slate-200/80 px-6 py-6 sm:px-10 lg:px-12 lg:py-8 flex flex-col justify-between">
        <div class="pointer-events-none absolute -right-24 -top-24 w-96 h-96 rounded-full bg-blue-50 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-20 bottom-0 w-80 h-80 rounded-full bg-slate-100/80 blur-3xl" aria-hidden="true"></div>

        <!-- Brand -->
        <a href="{{ route('landing-page.index') }}" class="relative z-10 flex items-center gap-3.5 group w-fit">
            @if ($schoolLogo)
                <div class="w-11 h-11 rounded-xl bg-[#FAFAF8] border border-slate-200/90 flex items-center justify-center shrink-0 overflow-hidden group-hover:border-[#2563EB]/40 transition">
                    <img src="{{ $schoolLogo }}" alt="{{ $schoolName }}" class="w-full h-full object-contain p-1">
                </div>
            @else
                <div class="w-11 h-11 rounded-xl bg-[#1E3A5F] text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            @endif
            <div class="leading-tight">
                <span class="block text-[15px] sm:text-[16px] font-extrabold tracking-tight text-slate-900">{{ $schoolName }}</span>
                <span class="block text-[11px] font-medium text-slate-500">Sistem Inventaris Buku</span>
            </div>
        </a>

        <!-- Konten Tengah -->
        <div class="relative z-10 hidden lg:flex flex-1 flex-col justify-center py-4 min-h-0">
            <span class="inline-flex w-fit items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-[11px] font-semibold text-[#1E3A5F]">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Area Anggota Perpustakaan
            </span>

            <h1 class="mt-4 text-3xl xl:text-[40px] font-extrabold leading-[1.12] tracking-tight text-slate-900">
                Kelola perpustakaan<br>
                <span class="text-[#1E3A5F]">lebih mudah.</span>
            </h1>
            <p class="mt-3 text-xs xl:text-sm text-slate-600 max-w-md leading-relaxed">
                Masuk untuk mengakses buku online, menyimpan riwayat baca, dan mengelola profil anggota {{ $schoolName }}.
            </p>

            <!-- Ilustrasi dalam Card Lembut -->
            <div class="relative mt-6 mx-auto w-full max-w-[360px] xl:max-w-[400px]">
                <div class="relative rounded-3xl bg-gradient-to-br from-blue-50/70 via-[#FAFAF8] to-slate-100 border border-slate-200/80 p-4 shadow-[0_18px_38px_rgba(15,23,42,0.06)] flex items-center justify-center">
                    <img src="{{ asset('assets/img/hero.png') }}"
                         alt="Ilustrasi {{ $schoolName }}"
                         class="relative z-10 w-full max-h-[210px] xl:max-h-[250px] object-contain select-none drop-shadow-[0_14px_24px_rgba(15,23,42,0.14)]">
                </div>

                <!-- Floating Card 1 -->
                <div class="float-a absolute top-4 -left-4 xl:-left-6 z-20 flex items-center gap-2.5 rounded-2xl bg-white border border-slate-200/90 text-slate-800 px-3 py-2 shadow-[0_12px_28px_rgba(15,23,42,0.08)]">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[11px] font-bold text-slate-900">Buku dikembalikan</span>
                        <span class="block text-[10px] text-slate-500">Laskar Pelangi · baru saja</span>
                    </span>
                </div>

                <!-- Floating Card 2 -->
                <div class="float-b absolute bottom-4 -right-3 xl:-right-5 z-20 flex items-center gap-2 rounded-2xl bg-[#1E3A5F] text-white px-3.5 py-2 shadow-lg">
                    <svg class="w-4 h-4 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                    <span class="text-[11px] font-bold">+12 pengunjung</span>
                </div>
            </div>
        </div>

        <p class="relative z-10 hidden lg:block text-[11px] text-slate-400">
            &copy; {{ date('Y') }} <span class="font-semibold text-slate-600">{{ $schoolName }}</span>. All rights reserved. &bull; Developed by
            <a href="https://barakadigital.my.id/" target="_blank" rel="noopener noreferrer"
               class="font-semibold text-[#2563EB] hover:underline">Baraka Digital</a>
        </p>
    </aside>

    <!-- Panel Kanan: Form Login -->
    <main class="relative flex items-center justify-center px-5 py-10 sm:px-10 lg:px-16 bg-[#FAFAF8]">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}"
               class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 border border-slate-200/90 shadow-sm transition hover:text-[#1E3A5F] hover:border-[#2563EB]/50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Kembali ke Beranda
            </a>

            <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                <div>
                    <h2 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">Selamat datang kembali</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Masuk sebagai anggota untuk mengakses buku online.</p>
                </div>

                @if (session('status'))
                    <div class="mt-5 flex items-start gap-2.5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-700">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4"
                      x-data="{ showPassword: false, loading: false }" @submit="loading = true">
                    @csrf

                    <div>
                        <label for="email" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username"
                                   placeholder="nama@sekolah.sch.id"
                                   class="block w-full pl-11 pr-4 py-3 rounded-xl bg-[#FAFAF8] text-sm text-slate-800 placeholder-slate-400 border transition focus:outline-none focus:bg-white focus:ring-4
                                          {{ $errors->has('email') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : 'border-slate-200 focus:border-[#2563EB] focus:ring-blue-50' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-[13px] font-semibold text-slate-700">Kata Sandi</label>
                        </div>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </span>
                            <input id="password" name="password"
                                   :type="showPassword ? 'text' : 'password'" type="password"
                                   required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="block w-full pl-11 pr-12 py-3 rounded-xl bg-[#FAFAF8] text-sm text-slate-800 placeholder-slate-400 border transition focus:outline-none focus:bg-white focus:ring-4
                                          {{ $errors->has('password') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : 'border-slate-200 focus:border-[#2563EB] focus:ring-blue-50' }}">
                            <button type="button" @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#1E3A5F] transition cursor-pointer">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember_me" class="flex items-center gap-2.5 cursor-pointer w-fit pt-0.5">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="w-4 h-4 rounded border-slate-300 text-[#1E3A5F] focus:ring-[#2563EB]">
                        <span class="text-[13px] text-slate-600">Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" :disabled="loading"
                            class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] disabled:opacity-70 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>
                            <path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                        </svg>
                        <span x-text="loading ? 'Memproses…' : 'Masuk'">Masuk</span>
                    </button>
                </form>

                <div class="mt-5 flex items-center gap-3">
                    <span class="h-px bg-slate-200 flex-1"></span>
                    <span class="text-xs text-slate-400">atau</span>
                    <span class="h-px bg-slate-200 flex-1"></span>
                </div>

                <a href="{{ route('google.redirect') }}"
                   class="mt-4 w-full inline-flex items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.27-4.74 3.27-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.65l-3.57-2.77c-.99.66-2.26 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84A11 11 0 0012 23z"/><path fill="#FBBC05" d="M5.84 14.11a6.6 6.6 0 010-4.22V7.05H2.18a11 11 0 000 9.9l3.66-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.05l3.66 2.84c.87-2.6 3.3-4.51 6.16-4.51z"/></svg>
                    Masuk dengan Google
                </a>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Belum punya akun? <a href="{{ route('member.register') }}" class="font-semibold text-[#2563EB] hover:underline">Daftar anggota</a>
                </p>
                <p class="mt-2.5 text-center text-xs text-slate-500">
                    Petugas/admin masuk melalui <a href="{{ route('admin.login') }}" class="font-semibold text-slate-700 hover:text-[#1E3A5F] hover:underline">halaman admin</a>.
                </p>
            </div>

            <p class="mt-6 text-center text-[11px] text-slate-400 lg:hidden">
                &copy; {{ date('Y') }} {{ $libraryName }}
            </p>
        </div>
    </main>
</div>

</body>
</html>