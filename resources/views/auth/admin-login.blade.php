<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $school = \App\Models\SchoolProfile::query()->first();
        $schoolName = $school?->name ?: 'Perpustakaan';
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
    <title>{{ $schoolName }} - Masuk Admin</title>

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
    </style>
</head>
<body class="min-h-screen bg-[#FAFAF8] text-slate-800 antialiased flex flex-col items-center justify-center px-4 py-10 relative overflow-x-hidden">

    <!-- Background logo berulang (watermark terlihat jelas & berwarna) -->
    @if ($schoolLogo)
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -inset-[20%] opacity-[0.14] -rotate-12"
                 style="background-image: url('{{ $schoolLogo }}'); background-size: 110px 110px; background-repeat: repeat; background-position: center;">
            </div>
        </div>
    @else
        <!-- Fallback pola dot halus jika logo belum diunggah -->
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] opacity-40" aria-hidden="true"></div>
    @endif
    <div class="pointer-events-none fixed -top-32 left-1/2 -translate-x-1/2 w-[560px] h-[320px] rounded-full bg-blue-100/60 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-[440px]">
        <!-- Tombol Kembali -->
        <div class="mb-5 flex items-center justify-between">
            <a href="{{ route('landing-page.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 border border-slate-200/90 shadow-sm hover:text-[#1E3A5F] hover:border-[#2563EB]/40 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Beranda
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1E3A5F]/10 border border-[#1E3A5F]/15 text-[11px] font-bold text-[#1E3A5F]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                Portal Internal
            </span>
        </div>

        <!-- Kartu Utama -->
        <div class="rounded-3xl bg-white border border-slate-200/90 shadow-[0_18px_40px_rgba(15,23,42,0.07)] overflow-hidden">
            <!-- Header Kartu Bernuansa Navy -->
            <div class="bg-[#1E3A5F] px-6 sm:px-8 py-6 text-white relative overflow-hidden">
                <div class="pointer-events-none absolute -right-10 -top-10 w-36 h-36 rounded-full bg-sky-400/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative flex items-center gap-4">
                    @if ($schoolLogo)
                        <div class="w-12 h-12 rounded-2xl bg-white p-1.5 shrink-0 shadow-sm flex items-center justify-center">
                            <img src="{{ $schoolLogo }}" alt="Logo {{ $schoolName }}" class="w-full h-full object-contain">
                        </div>
                    @else
                        <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-sky-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-blue-200">Masuk Petugas / Admin</p>
                        <h1 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">{{ $schoolName }}</h1>
                    </div>
                </div>
            </div>

            <!-- Body Form -->
            <div class="p-6 sm:p-8">
                @if (session('status'))
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-700">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4"
                      x-data="{ showPassword: false, loading: false }" @submit="loading = true">
                    @csrf

                    <div>
                        <label for="email" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email Petugas</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username"
                                   placeholder="admin@sekolah.sch.id"
                                   class="block w-full pl-11 pr-4 py-3 rounded-xl bg-[#FAFAF8] text-sm text-slate-800 placeholder-slate-400 border transition focus:outline-none focus:bg-white focus:ring-4
                                          {{ $errors->has('email') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : 'border-slate-200 focus:border-[#2563EB] focus:ring-blue-50' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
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

                    <label class="flex items-center gap-2.5 text-[13px] text-slate-600 cursor-pointer w-fit pt-0.5">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#1E3A5F] focus:ring-[#2563EB]">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" :disabled="loading"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] disabled:opacity-70 text-white text-sm font-bold py-3 shadow-sm transition cursor-pointer">
                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>
                            <path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                        </svg>
                        <span x-text="loading ? 'Memproses…' : 'Masuk ke Dashboard'">Masuk ke Dashboard</span>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Bukan petugas?
                        <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] hover:underline">Login pengunjung / member</a>
                    </p>
                </div>
            </div>
        </div>

        <p class="mt-6 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} {{ $schoolName }} &bull; Developed by
            <a href="https://barakadigital.my.id/" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#2563EB] hover:underline">Baraka Digital</a>
        </p>
    </div>
</body>
</html>