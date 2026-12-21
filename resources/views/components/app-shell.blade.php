@props(['menuGroups' => [], 'activeModule' => null])
@php
    $school = \App\Models\SchoolProfile::query()->first();
    $schoolName = $school?->name ?: ((config('app.name') && config('app.name') !== 'Laravel') ? config('app.name') : 'Perpustakaan');
    $logo = $school?->logo_path;
    $schoolLogo = $logo
        ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])
            ? $logo
            : (\Illuminate\Support\Str::startsWith($logo, ['storage/', 'assets/', 'images/'])
                ? asset($logo)
                : asset('storage/'.ltrim($logo, '/'))))
        : null;
@endphp

<div x-data="{ sidebarOpen: false, desktopExpanded: true, query: '', logoutConfirm: false }" class="min-h-screen bg-[#f3f4f6]">
    <!-- Top bar -->
    <header class="sticky top-0 z-40 bg-white border-b border-[#e5e5e5] shadow-sm">
        <div class="relative h-14 px-3 sm:px-4 flex items-center gap-3">
            <button @click="sidebarOpen = !sidebarOpen; desktopExpanded = !desktopExpanded" class="p-2 rounded-full hover:bg-[#f2f2f2] text-[#0f0f0f]" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                @if ($schoolLogo)
                    <div class="w-9 h-9 rounded-lg bg-white ring-1 ring-[#e5e5e5] flex items-center justify-center overflow-hidden">
                        <img src="{{ $schoolLogo }}" alt="{{ $schoolName }}" class="w-full h-full object-contain p-0.5">
                    </div>
                @else
                    <div class="w-9 h-9 rounded-lg bg-[#fdf6f4] ring-1 ring-[#f3c9c2] text-[#C9402F] flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                @endif
                <div class="leading-tight min-w-0">
                    <span class="block text-[13px] sm:text-[14px] font-bold text-[#0f0f0f] tracking-tight truncate max-w-[180px] sm:max-w-[260px]">{{ $schoolName }}</span>
                    <span class="block text-[11px] font-normal text-[#606060]">Sistem Inventaris Buku</span>
                </div>
            </a>

            <div class="flex-1 max-w-2xl mx-auto hidden md:flex items-center">
                <div class="flex w-full">
                    <div class="relative flex-1">
                        <input x-model="query" type="text" placeholder="Cari modul, buku, atau anggota..." class="w-full h-10 pl-4 pr-10 rounded-l-full border border-[#d8d8d8] bg-white text-[13px] text-[#0f0f0f] placeholder-[#888] focus:outline-none focus:border-[#F5C46B] focus:ring-1 focus:ring-[#F5C46B]">
                        <svg class="w-4 h-4 text-[#606060] absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    </div>
                    <button class="h-10 px-5 rounded-r-full border border-l-0 border-[#d8d8d8] bg-[#F5C46B] hover:bg-[#EDB04A] text-slate-900" title="Cari">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    </button>
                </div>
            </div>

            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('visits.create') }}" class="hidden sm:inline-flex items-center gap-2 h-9 px-3 rounded-full border border-[#d3d3d3] bg-white hover:bg-[#f7f7f7] text-[12px] font-medium text-[#0f0f0f]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.68 0-5.216-.584-7.5-1.632z"/></svg>
                    <span>Form Kunjungan</span>
                </a>
                <a href="{{ route('modules.show','loans') }}" class="hidden sm:inline-flex items-center gap-2 h-9 px-3 rounded-full bg-[#f2f2f2] ring-1 ring-[#e5e5e5] hover:bg-[#e8e8e8] text-[12px] font-medium text-[#0f0f0f]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                    <span>Transaksi</span>
                </a>
                <div x-data="{open:false}" class="relative">
                    <button @click="open=!open" class="w-8 h-8 rounded-full bg-[#F5C46B] text-slate-900 text-[12px] font-bold flex items-center justify-center ring-2 ring-[#e5e5e5]">
                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                    </button>
                    <div x-show="open" @click.outside="open=false" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-56 bg-white border border-[#e5e5e5] rounded-xl shadow-xl py-2 z-[60]">
                        <div class="px-4 py-2 border-b border-[#f0f0f0]">
                            <div class="text-[13px] font-medium text-[#0f0f0f]">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] text-[#606060]">{{ Auth::user()->email }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-[13px] text-[#0f0f0f] hover:bg-[#f2f2f2]">Profil</a>
                        <button type="button" @click="open=false; logoutConfirm=true" class="w-full text-left px-4 py-2 text-[13px] text-[#c0392b] hover:bg-[#fdf2f1]">Keluar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile search -->
        <div class="relative md:hidden px-3 pb-3">
            <div class="relative">
                <input x-model="query" type="text" placeholder="Cari modul..." class="w-full h-10 pl-4 pr-10 rounded-full border border-[#d8d8d8] bg-white text-[13px] text-[#0f0f0f] placeholder-[#888] focus:outline-none focus:bg-white focus:border-[#F5C46B]">
                <svg class="w-4 h-4 text-[#606060] absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside :class="desktopExpanded ? 'w-60 px-3' : 'w-[72px] px-1'" class="hidden lg:block shrink-0 py-3 sticky top-[57px] h-[calc(100vh-57px)] overflow-y-auto overflow-x-hidden border-r border-[#efefef] bg-white transition-all duration-200">
            @php
                $isHome = request()->routeIs('dashboard');
                $linkBase = 'flex items-center gap-3 px-3 py-2 rounded-lg text-[12px] text-[#0f0f0f]';
            @endphp

            <!-- Collapsed mini -->
            <div x-show="!desktopExpanded" x-cloak>
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 py-3 rounded-lg {{ $isHome ? 'bg-[#f2f2f2]' : 'hover:bg-[#f2f2f2]' }} text-[#0f0f0f]" title="Beranda">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                    <span class="text-[9px]">Beranda</span>
                </a>
                <a href="{{ route('books.index') }}" class="flex flex-col items-center gap-1 py-3 rounded-lg {{ $activeModule==='books' ? 'bg-[#f2f2f2]' : 'hover:bg-[#f2f2f2]' }} text-[#0f0f0f]" title="Koleksi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="text-[9px]">Koleksi</span>
                </a>
                <a href="{{ route('modules.show','loans') }}" class="flex flex-col items-center gap-1 py-3 rounded-lg {{ $activeModule==='loans' ? 'bg-[#f2f2f2]' : 'hover:bg-[#f2f2f2]' }} text-[#0f0f0f]" title="Sirkulasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span class="text-[9px]">Sirkulasi</span>
                </a>
                <a href="{{ route('modules.show','members') }}" class="flex flex-col items-center gap-1 py-3 rounded-lg {{ $activeModule==='members' ? 'bg-[#f2f2f2]' : 'hover:bg-[#f2f2f2]' }} text-[#0f0f0f]" title="Anggota">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-1a4 4 0 00-4-4H5a4 4 0 00-4 4v1m16 0v-1a4 4 0 00-3-3.87M13 7a4 4 0 11-8 0 4 4 0 018 0zm5 3a3 3 0 100-6"/></svg>
                    <span class="text-[9px]">Anggota</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 py-3 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-[#f2f2f2]' : 'hover:bg-[#f2f2f2]' }} text-[#0f0f0f]" title="Anda">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-[9px]">Anda</span>
                </a>
            </div>

            <!-- Expanded -->
            <div x-show="desktopExpanded">
                <a href="{{ route('dashboard') }}" class="{{ $linkBase }} {{ $isHome ? 'bg-[#f2f2f2] font-medium' : 'hover:bg-[#f2f2f2]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                    <span class="truncate">Beranda</span>
                </a>
                <a href="{{ route('books.index') }}" class="{{ $linkBase }} {{ $activeModule==='books' ? 'bg-[#f2f2f2] font-medium' : 'hover:bg-[#f2f2f2]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="truncate">Koleksi Buku</span>
                </a>
                <a href="{{ route('modules.show','loans') }}" class="{{ $linkBase }} {{ $activeModule==='loans' ? 'bg-[#f2f2f2] font-medium' : 'hover:bg-[#f2f2f2]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span class="truncate">Sirkulasi</span>
                </a>
                <a href="{{ route('modules.show','members') }}" class="{{ $linkBase }} {{ $activeModule==='members' ? 'bg-[#f2f2f2] font-medium' : 'hover:bg-[#f2f2f2]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-1a4 4 0 00-4-4H5a4 4 0 00-4 4v1m16 0v-1a4 4 0 00-3-3.87M13 7a4 4 0 11-8 0 4 4 0 018 0zm5 3a3 3 0 100-6"/></svg>
                    <span class="truncate">Anggota</span>
                </a>
                <div class="my-3 border-t border-[#e5e5e5]"></div>
                <div class="px-3 py-1 text-[12px] font-semibold text-[#0f0f0f]">Modul Anda</div>
                @foreach ($menuGroups as $group)
                    <details class="group" @if (collect($group['items'])->contains('slug', $activeModule)) open @endif>
                        <summary class="list-none flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#f2f2f2] text-[12px] text-[#0f0f0f] cursor-pointer">
                            <span class="w-[18px] h-[18px] text-[#606060] shrink-0">
                                @if($group['icon']==='books')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13"/></svg>
                                @elseif($group['icon']==='users')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                @elseif($group['icon']==='loan')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                @elseif($group['icon']==='asset')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8 4-8-4m16 0l-8-4-8 4m16 0v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                @elseif($group['icon']==='report')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m3 6V7m3 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                @elseif($group['icon']==='settings')<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @else<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                @endif
                            </span>
                            <span class="flex-1 truncate">{{ $group['title'] }}</span>
                            <svg class="w-3.5 h-3.5 text-[#606060] group-open:rotate-180 transition shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 9l6 6 6-6"/></svg>
                        </summary>
                        <div class="ml-[21px] pl-3 pr-2 pb-1 space-y-0.5 border-l border-[#d8d8d8]">
                            @foreach ($group['items'] as $item)
                                <a href="{{ \App\Support\ModuleMenu::url($item['slug']) }}" class="relative flex items-center justify-between gap-2 pl-3 pr-2 py-1.5 rounded-md text-[11px] {{ $activeModule === $item['slug'] ? 'bg-[#f2f2f2] font-medium text-[#0f0f0f]' : 'hover:bg-[#f2f2f2] text-[#444]' }}">
                                    <span class="absolute -left-3 top-1/2 w-2.5 border-t border-[#d8d8d8]"></span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    <span class="text-[9px] text-[#909090]">{{ $item['count'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </div>
        </aside>

        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="absolute inset-0 bg-black/40" @click="sidebarOpen=false"></div>
            <div class="absolute left-0 top-0 bottom-0 w-72 bg-white shadow-xl p-3 overflow-y-auto">
                <div class="flex items-center justify-between mb-3">
                    <div class="font-semibold">Menu</div>
                    <button @click="sidebarOpen=false" class="p-2 rounded-full hover:bg-[#f2f2f2]"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg></button>
                </div>
                <a href="{{ route('dashboard') }}" class="block px-2 py-1.5 mb-2 rounded-md text-[12px] {{ $isHome ? 'bg-[#f2f2f2] font-medium' : 'hover:bg-[#f2f2f2]' }}">Beranda</a>
                @foreach ($menuGroups as $group)
                    <div class="mb-3">
                        <div class="px-2 py-1 text-[10px] font-semibold text-[#606060] uppercase tracking-wide">{{ $group['title'] }}</div>
                        <div class="ml-2 pl-3 border-l border-[#d8d8d8] space-y-0.5">
                            @foreach ($group['items'] as $item)
                                <a href="{{ \App\Support\ModuleMenu::url($item['slug']) }}" class="relative flex items-center justify-between pl-3 pr-2 py-1.5 rounded-md text-[11px] {{ $activeModule === $item['slug'] ? 'bg-[#f2f2f2] font-medium text-[#0f0f0f]' : 'hover:bg-[#f2f2f2] text-[#444]' }}">
                                    <span class="absolute -left-3 top-1/2 w-2.5 border-t border-[#d8d8d8]"></span>
                                    <span>{{ $item['label'] }}</span><span class="text-[9px] text-[#888]">{{ $item['count'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main content -->
        <main class="flex-1 min-w-0 px-3 sm:px-6 py-4">
            {{ $slot }}
        </main>
    </div>

    <div x-show="logoutConfirm" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-black/45" @click="logoutConfirm=false"></div>
        <div x-show="logoutConfirm" x-transition @keydown.escape.window="logoutConfirm=false" class="relative w-full max-w-sm rounded-2xl bg-white border border-[#e5e5e5] shadow-2xl p-6">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-[#fdf2f1] text-[#c0392b] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                </div>
                <div>
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Keluar dari akun?</h3>
                    <p class="mt-1 text-[12px] text-[#606060]">Sesi Anda akan diakhiri dan perlu masuk kembali untuk mengakses dashboard.</p>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button" @click="logoutConfirm=false" class="px-4 py-2 rounded-lg border border-[#d3d3d3] text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#C9402F] hover:bg-[#b73728] text-[12px] font-semibold text-white">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
