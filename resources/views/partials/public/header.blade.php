@php
    $headerVariant = $headerVariant ?? 'public';
    $schoolLanding = \App\Models\SchoolProfile::query()->first();
    $schoolNameLanding = $schoolLanding?->name ?? config('app.name', 'Perpustakaan');
    $logoLanding = $schoolLanding?->logo_path;
    $schoolLogoLanding = null;
    if (! empty($logoLanding)) {
        if (\Illuminate\Support\Str::startsWith($logoLanding, ['http://', 'https://', '/'])) {
            $schoolLogoLanding = $logoLanding;
        } elseif (\Illuminate\Support\Str::startsWith($logoLanding, ['storage/', 'assets/', 'images/'])) {
            $schoolLogoLanding = asset($logoLanding);
        } else {
            $schoolLogoLanding = asset('storage/'.preg_replace('#^public/#', '', $logoLanding));
        }
    }
    $isMember = $headerVariant === 'member';
    $isMemberLoggedIn = \Illuminate\Support\Facades\Auth::guard('member')->check();
    $isAdminLoggedIn = \Illuminate\Support\Facades\Auth::guard('web')->check();
    $homeUrl = $isMember ? route('member.dashboard') : route('landing-page.index');
@endphp

<header class="sticky top-0 z-40 transition-all duration-300"
        :class="scrolled ? 'bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-sm' : 'bg-white border-b border-slate-200/70'"
        x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 8">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
        <div class="flex items-center justify-between h-16 sm:h-[72px]">
            <!-- Brand / Logo -->
            <a href="{{ $homeUrl }}" class="flex items-center gap-3 group shrink-0">
                @if (!empty($schoolLogoLanding))
                    <img src="{{ $schoolLogoLanding }}" alt="Logo"
                         class="w-10 h-10 rounded-xl object-contain bg-[#FAFAF8] p-1 border border-slate-200/90 group-hover:border-[#2563EB]/40 transition">
                @else
                    <div class="w-10 h-10 rounded-xl bg-[#1E3A5F] text-white flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                @endif
                <div class="leading-tight">
                    <span class="block text-[11px] font-medium text-slate-500">{{ $schoolLanding?->short_name ?? $schoolNameLanding }}</span>
                    <span class="block text-[14px] sm:text-[15px] font-extrabold text-slate-900 tracking-tight group-hover:text-[#1E3A5F] transition">{{ $isMember ? 'Area Anggota' : 'Sistem Inventaris Buku' }}</span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden md:flex items-center gap-1.5 text-[13.5px]" aria-label="Navigasi Utama">
                @if ($isMember)
                    <a href="{{ route('member.dashboard') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('member.dashboard') ? 'font-bold text-[#1E3A5F] bg-blue-50 border border-blue-200/70' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Beranda</a>
                    <a href="{{ route('member.books.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('member.books.*') ? 'font-bold text-[#1E3A5F] bg-blue-50 border border-blue-200/70' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Buku Online</a>
                    <a href="{{ route('member.history.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('member.history.*') ? 'font-bold text-[#1E3A5F] bg-blue-50 border border-blue-200/70' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Riwayat</a>
                    <a href="{{ route('member.profile.show') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('member.profile.*') ? 'font-bold text-[#1E3A5F] bg-blue-50 border border-blue-200/70' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Profil</a>
                    <form method="POST" action="{{ route('member.logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-[13px] font-semibold shadow-sm transition cursor-pointer">Keluar</button>
                    </form>
                @else
                    @foreach ([['route' => 'landing-page.index', 'label' => 'Home'], ['route' => 'landing-page.catalog', 'label' => 'Katalog'], ['route' => 'landing-page.profile', 'label' => 'Profil']] as $nav)
                        <a href="{{ route($nav['route']) }}"
                           class="px-4 py-2 rounded-full transition {{ request()->routeIs($nav['route']) ? 'font-bold text-[#1E3A5F] bg-blue-50 border border-blue-200/70' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            {{ $nav['label'] }}
                        </a>
                    @endforeach

                    <div class="w-px h-5 bg-slate-200 mx-2" aria-hidden="true"></div>

                    @if ($isAdminLoggedIn)
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-[13px] font-semibold shadow-sm transition">Dashboard</a>
                    @elseif ($isMemberLoggedIn)
                        <a href="{{ route('member.dashboard') }}" class="px-5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-[13px] font-semibold shadow-sm transition">Area Anggota</a>
                    @elseif (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-5 py-2 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-[13px] font-semibold shadow-sm transition">Masuk</a>
                    @endif
                @endif
            </nav>

            <!-- Tombol Menu Mobile -->
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden p-2 rounded-xl border border-slate-200 bg-[#FAFAF8] text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                    aria-label="Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div x-show="mobileMenuOpen" x-cloak x-transition
         class="md:hidden border-t border-slate-200/80 px-5 pt-3 pb-5 space-y-1.5 bg-white shadow-lg">
        @if ($isMember)
            <a href="{{ route('member.dashboard') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('member.dashboard') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('member.books.index') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('member.books.*') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Buku Online</a>
            <a href="{{ route('member.history.index') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('member.history.*') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Riwayat</a>
            <a href="{{ route('member.profile.show') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('member.profile.*') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Profil</a>
            <form method="POST" action="{{ route('member.logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="w-full text-center py-2.5 rounded-xl bg-[#1E3A5F] text-white text-sm font-semibold">Keluar</button>
            </form>
        @else
            <a href="{{ route('landing-page.index') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('landing-page.index') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Home</a>
            <a href="{{ route('landing-page.catalog') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('landing-page.catalog') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Katalog</a>
            <a href="{{ route('landing-page.profile') }}" class="block py-2.5 px-3.5 rounded-xl text-sm {{ request()->routeIs('landing-page.profile') ? 'font-bold text-[#1E3A5F] bg-blue-50' : 'text-slate-600 hover:bg-slate-50' }}">Profil</a>
            <div class="pt-2">
                @if ($isAdminLoggedIn)
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center py-2.5 rounded-xl bg-[#1E3A5F] text-white text-sm font-semibold">Dashboard</a>
                @elseif ($isMemberLoggedIn)
                    <a href="{{ route('member.dashboard') }}" class="block w-full text-center py-2.5 rounded-xl bg-[#1E3A5F] text-white text-sm font-semibold">Area Anggota</a>
                @elseif (Route::has('login'))
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 rounded-xl bg-[#1E3A5F] text-white text-sm font-semibold">Masuk</a>
                @endif
            </div>
        @endif
    </div>
</header>