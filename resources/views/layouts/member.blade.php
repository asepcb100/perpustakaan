<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $school = \App\Models\SchoolProfile::query()->first();
        $schoolName = $school?->name ?: 'Perpustakaan';
        $pageTitle = ($pageTitle ?? 'Area Anggota') . ' - ' . $schoolName;

        $logo = $school?->logo_path;
        $schoolLogo = null;
        if (! empty($logo)) {
            if (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])) {
                $schoolLogo = $logo;
            } elseif (\Illuminate\Support\Str::startsWith($logo, ['storage/', 'assets/', 'images/'])) {
                $schoolLogo = asset($logo);
            } else {
                $schoolLogo = asset('storage/'.preg_replace('#^public/#', '', $logo));
            }
        }

        $user = $member ?? request()->user();
        $userName = $user?->name ?: 'Anggota';
        $initial = mb_strtoupper(mb_substr($userName, 0, 1));

        $icons = [
            'home' => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
            'books' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'history' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'user' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'globe' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM3 12h18M12 3c2.5 2.5 3.75 5.5 3.75 9S14.5 18.5 12 21c-2.5-2.5-3.75-5.5-3.75-9S9.5 5.5 12 3z',
        ];
        $icon = fn ($name) => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$icons[$name].'"/></svg>';

        $nav = [
            ['Beranda', 'member.dashboard', 'member.dashboard', 'home'],
            ['Buku Online', 'member.books.index', 'member.books.*', 'books'],
            ['Riwayat', 'member.history.index', 'member.history.*', 'history'],
            ['Profil', 'member.profile.show', 'member.profile.*', 'user'],
        ];
    @endphp
    <title>{{ $pageTitle }}</title>
    @if ($schoolLogo)
        <link rel="icon" href="{{ $schoolLogo }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } };</script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#F6F8FC] text-slate-800 antialiased">
<div x-data="{ sidebarOpen: false, desktopExpanded: true, query: '', logoutConfirm: false }"
     @keydown.escape.window="sidebarOpen = false; logoutConfirm = false" class="min-h-screen">
    {{-- Header --}}
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-xl border-b border-slate-200/70">
        <div class="h-16 px-3 sm:px-5 flex items-center gap-3">
            <button type="button" @click="window.innerWidth >= 1024 ? desktopExpanded = !desktopExpanded : sidebarOpen = !sidebarOpen" class="p-2 rounded-xl hover:bg-slate-100" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <span class="w-10 h-10 shrink-0 rounded-xl bg-white ring-1 ring-slate-200 shadow-sm flex items-center justify-center overflow-hidden text-blue-600">
                    @if ($schoolLogo)
                        <img src="{{ $schoolLogo }}" alt="{{ $schoolName }}" class="w-full h-full object-contain p-1">
                    @else
                        {!! $icon('books') !!}
                    @endif
                </span>
                <span class="hidden sm:block leading-tight min-w-0">
                    <span class="block text-sm font-bold tracking-tight truncate max-w-[220px]">{{ $schoolName }}</span>
                    <span class="block text-[11px] text-slate-500">Area Anggota</span>
                </span>
            </a>
            @if (request()->routeIs('member.dashboard'))
                <div class="flex-1 max-w-xl mx-auto hidden md:block">
                    <input x-model="query" type="search" placeholder="Cari buku di dashboard..." class="w-full h-10 px-4 rounded-full bg-slate-100/80 ring-1 ring-slate-200 text-[13px] outline-none focus:bg-white focus:ring-2 focus:ring-blue-400">
                </div>
            @endif
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('member.books.index') }}" class="hidden sm:inline-flex items-center gap-2 h-10 px-4 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-500/20">
                    {!! $icon('books') !!} Baca Buku
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open" class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 text-white text-sm font-bold ring-2 ring-white shadow" aria-label="Akun">{{ $initial }}</button>
                    <div x-show="open" @click.outside="open = false" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-60 bg-white ring-1 ring-slate-200 rounded-2xl shadow-xl p-2 z-[60]">
                        <div class="px-3 py-2 mb-1 border-b border-slate-100">
                            <div class="text-[13px] font-semibold">{{ $userName }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $user?->email }}</div>
                        </div>
                        <a href="{{ route('member.profile.show') }}" class="block px-3 py-2 rounded-xl text-[13px] hover:bg-slate-50">Profil</a>
                        <button type="button" @click="open = false; logoutConfirm = true" class="w-full text-left px-3 py-2 rounded-xl text-[13px] text-rose-700 hover:bg-rose-50">Keluar</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        {{-- Sidebar Desktop --}}
        <aside :class="desktopExpanded ? 'w-64 px-3' : 'w-[76px] px-2'" class="hidden lg:flex flex-col w-64 px-3 shrink-0 py-4 sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto overflow-x-hidden border-r border-slate-200/70 bg-white transition-all duration-200">
            <nav class="space-y-1">
                @foreach ($nav as [$label, $route, $match, $key])
                    <a href="{{ route($route) }}" title="{{ $label }}" :class="desktopExpanded ? '' : 'justify-center !px-0'" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ request()->routeIs($match) ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold shadow-md shadow-blue-500/15' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        {!! $icon($key) !!}
                        <span x-show="desktopExpanded" class="truncate">{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
            <a href="{{ route('landing-page.index') }}" title="Website Perpustakaan" :class="desktopExpanded ? '' : 'justify-center !px-0'" class="mt-auto flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs text-slate-600 hover:bg-slate-100">
                {!! $icon('globe') !!}
                <span x-show="desktopExpanded" class="truncate">Website Perpustakaan</span>
            </a>
        </aside>

        {{-- Drawer Mobile --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="sidebarOpen = false"></div>
            <div class="absolute left-0 inset-y-0 w-72 bg-white shadow-xl p-3 overflow-y-auto rounded-r-2xl">
                <div class="flex items-center justify-between mb-3">
                    <div class="font-semibold px-2">Menu</div>
                    <button type="button" @click="sidebarOpen = false" class="p-2 rounded-xl hover:bg-slate-100" aria-label="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
                <nav class="space-y-1">
                    @foreach ($nav as [$label, $route, $match, $key])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ request()->routeIs($match) ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">{!! $icon($key) !!} {{ $label }}</a>
                    @endforeach
                    <a href="{{ route('landing-page.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs text-slate-600 hover:bg-slate-100">{!! $icon('globe') !!} Website Perpustakaan</a>
                </nav>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-[calc(100vh-4rem)]">
            <main class="flex-1">
                @yield('content')
            </main>
            <footer class="px-6 pt-5 pb-24 lg:pb-5 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} {{ $schoolName }} &bull; Developed by
                <a href="https://barakadigital.my.id/" target="_blank" rel="noopener noreferrer" class="font-medium text-blue-600 hover:underline">Baraka Digital</a>
            </footer>
        </div>
    </div>

    {{-- Bottom Navigation (Khusus Mobile / Tablet kecil) --}}
    <nav class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white/95 backdrop-blur-xl border-t border-slate-200/80 shadow-[0_-4px_20px_-6px_rgba(15,23,42,0.08)]">
        <div class="grid grid-cols-4 h-16 px-2">
            @foreach ($nav as [$label, $route, $match, $key])
                @php $active = request()->routeIs($match); @endphp
                <a href="{{ route($route) }}"
                   class="relative flex flex-col items-center justify-center gap-1 rounded-xl transition {{ $active ? 'text-blue-600' : 'text-slate-500 hover:text-slate-800' }}">
                    @if ($active)
                        <span class="absolute top-0 w-8 h-1 rounded-b-full bg-blue-600"></span>
                    @endif
                    <span class="transition-transform {{ $active ? 'scale-105' : '' }}">
                        {!! $icon($key) !!}
                    </span>
                    <span class="text-[10px] leading-none truncate max-w-full px-1 {{ $active ? 'font-bold' : 'font-medium' }}">
                        {{ $label === 'Buku Online' ? 'Buku' : $label }}
                    </span>
                </a>
            @endforeach
        </div>
    </nav>

    {{-- Modal Konfirmasi Keluar --}}
    <div x-show="logoutConfirm" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-sm" @click="logoutConfirm = false"></div>
        <div class="relative w-full max-w-sm rounded-3xl bg-white shadow-2xl p-6">
            <h3 class="text-base font-bold">Keluar dari akun?</h3>
            <p class="mt-1 text-xs text-slate-500">Sesi Anda akan diakhiri dan perlu masuk kembali untuk mengakses area anggota.</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" @click="logoutConfirm = false" class="px-4 py-2 rounded-full ring-1 ring-slate-200 text-xs font-semibold hover:bg-slate-50">Batal</button>
                <form method="POST" action="{{ route('member.logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-xs font-semibold text-white">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>