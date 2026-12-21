<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    @php
        $statusBadge = function ($status) {
            $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
            return match ($value) {
                'diajukan' => 'bg-blue-50 text-blue-700 ring-blue-200',
                'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-700 ring-rose-200',
                'ditutup' => 'bg-amber-50 text-amber-800 ring-amber-200',
                default => 'bg-slate-50 text-slate-700 ring-slate-200',
            };
        };
        $statusLabel = fn ($status) => $status instanceof \BackedEnum && method_exists($status, 'label') ? $status->label() : ucfirst((string) $status);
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

        $hasPending = $pendingMembers > 0;
        $pendingLabel = $pendingMembers > 99 ? '99+' : $pendingMembers;

        $icons = [
            'home' => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
            'books' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'loan' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
            'users' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'asset' => 'M20 7l-8 4-8-4m16 0l-8-4-8 4m16 0v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
            'report' => 'M9 17v-6m3 6V7m3 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z',
            'settings' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
            'building' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5',
            'clock' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'return' => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
            'cart' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l2.4 9h10.5l2.1-7.5H5.6M9 20.25h.008v.008H9v-.008zm8.25 0h.008v.008h-.008v-.008z',
            'globe' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM3 12h18M12 3c2.5 2.5 3.75 5.5 3.75 9S14.5 18.5 12 21c-2.500-2.500-3.750-5.500-3.750-9S9.500 5.500 12 3z',
            'megaphone' => 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46',
        ];
        $svg = fn ($name, $class = 'w-5 h-5') => new \Illuminate\Support\HtmlString('<svg class="'.$class.'" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="'.($icons[$name] ?? $icons['building']).'"/></svg>');

        $nav = [
            ['Beranda', route('dashboard'), 'home', true],
            ['Koleksi Buku', route('books.index'), 'books', false],
            ['Sirkulasi', route('loans.index'), 'loan', false],
            ['Anggota', route('members.index'), 'users', false],
        ];
        $cards = [
            ['Kunjungan Hari Ini', $visitToday, 'Bulan ini: '.$visitMonth, 'users', 'bg-sky-50 text-sky-600'],
            ['Peminjaman Aktif', $activeLoans, 'Sedang dipinjam', 'books', 'bg-violet-50 text-violet-600'],
            ['Pengembalian Hari Ini', $returnedToday, 'Buku kembali', 'return', 'bg-emerald-50 text-emerald-600'],
            ['Terlambat', $overdueLoans, 'Lewat jatuh tempo', 'clock', 'bg-rose-50 text-rose-600'],
            ['Pengadaan', $stats['procurement_requests'] ?? 0, 'Permintaan tercatat', 'cart', 'bg-orange-50 text-orange-600'],
            ['Baca Online Hari Ini', $onlineReadsToday, 'Login member: '.$memberLoginsToday, 'books', 'bg-teal-50 text-teal-600'],
            ['Kunjungan Website', $siteVisitsToday, 'Unik: '.$siteVisitorsToday.' · 7 hari: '.$siteVisits7Days, 'globe', 'bg-indigo-50 text-indigo-600'],
        ];
        $card = 'rounded-2xl bg-white ring-1 ring-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.03),0_8px_24px_-12px_rgba(15,23,42,.10)]';
        $th = 'px-5 py-3 text-left text-[10px] font-semibold uppercase tracking-wider';
        $td = 'px-5 py-3';
    @endphp

    <style>
        [x-cloak] { display: none !important; }
        @keyframes megaphone-shake {
            0%, 55%, 100% { transform: rotate(0); }
            60% { transform: rotate(-16deg) scale(1.1); }
            66% { transform: rotate(14deg) scale(1.12); }
            72% { transform: rotate(-11deg) scale(1.1); }
            78% { transform: rotate(8deg); }
            84% { transform: rotate(-4deg); }
            90% { transform: rotate(2deg); }
        }
        .megaphone-shake { animation: megaphone-shake 1.8s ease-in-out infinite; transform-origin: 40% 60%; }
        @keyframes notif-ping { 75%, 100% { transform: scale(2); opacity: 0; } }
        .notif-ping { animation: notif-ping 1.4s cubic-bezier(0,0,.2,1) infinite; }
        @media (prefers-reduced-motion: reduce) { .megaphone-shake, .notif-ping { animation: none; } }
    </style>

    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div x-data="{ query: '' }" class="space-y-5">

    @php
        $hour = (int) now()->format('G');
        $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $box = 'rounded-2xl bg-white p-5 shadow-[0_2px_16px_-6px_rgba(30,64,175,.12)] ring-1 ring-slate-100';
        $more = 'shrink-0 text-xs font-medium text-blue-600 hover:underline';
        $show = "query === '' || \$el.dataset.search.includes(query.toLowerCase())";
        $onTime = max($activeLoans - $overdueLoans, 0);
        $donut = [
            ['Dipinjam, tepat waktu', $onTime, '#0ea5e9'],
            ['Terlambat', $overdueLoans, '#ef4444'],
            ['Kembali hari ini', $returnedToday, '#22c55e'],
        ];
        $total = array_sum(array_column($donut, 1));
        $stops = [];
        $acc = 0;
        foreach ($donut as [, $n, $color]) {
            $from = $total ? $acc / $total * 100 : 0;
            $acc += $n;
            $to = $total ? $acc / $total * 100 : 0;
            $stops[] = "$color $from% $to%";
        }
        $ringBg = $total ? 'conic-gradient('.implode(',', $stops).')' : '#e2e8f0';
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">{{ $greet }}, {{ Auth::user()->name }}!</h1>
            <p class="mt-1 text-sm text-slate-500">Ini yang terjadi di perpustakaan hari ini.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500">{{ now()->translatedFormat('D, d M Y') }}</span>
            <a href="{{ route('visits.create') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-white ring-1 ring-slate-200 text-xs font-semibold hover:bg-slate-50">{{ $svg('users', 'w-4 h-4') }} Catat Kunjungan</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('member-approvals.index') }}" class="rounded-2xl p-5 bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-orange-500/25 relative flex items-center gap-4 transition hover:-translate-y-0.5">
            <span class="w-14 h-14 shrink-0 rounded-full bg-white/20 text-white flex items-center justify-center">{{ $svg('megaphone', 'w-7 h-7'.($hasPending ? ' megaphone-shake' : '')) }}</span>
            <span class="min-w-0">
                <span class="block text-xs text-white/90">Member Menunggu</span>
                <span class="block text-2xl font-extrabold tabular-nums">{{ $pendingMembers }}</span>
                <span class="block text-[11px] text-white/80">Aktif: {{ $activeMembers }} &middot; Tinjau &rarr;</span>
            </span>
            @if ($hasPending)
                <span class="absolute top-3 right-3 flex min-w-[22px] h-[22px]">
                    <span class="notif-ping absolute inset-0 rounded-full bg-rose-400 opacity-75"></span>
                    <span class="relative min-w-[22px] h-[22px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $pendingLabel }}</span>
                </span>
            @endif
        </a>
        @php
            $skins = [
                'Kunjungan Hari Ini' => ['bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/25', 'bg-white/20 text-white'],
                'Peminjaman Aktif' => ['bg-violet-50 ring-1 ring-violet-100', 'bg-violet-100 text-violet-600'],
                'Pengembalian Hari Ini' => ['bg-emerald-50 ring-1 ring-emerald-100', 'bg-emerald-100 text-emerald-600'],
                'Terlambat' => ['bg-rose-50 ring-1 ring-rose-100', 'bg-rose-100 text-rose-600'],
                'Pengadaan' => ['bg-orange-50 ring-1 ring-orange-100', 'bg-orange-100 text-orange-600'],
                'Baca Online Hari Ini' => ['bg-teal-50 ring-1 ring-teal-100', 'bg-teal-100 text-teal-600'],
                'Kunjungan Website' => ['bg-fuchsia-50 ring-1 ring-fuchsia-100', 'bg-fuchsia-100 text-fuchsia-600'],
            ];
        @endphp
        @foreach ($cards as [$label, $value, $note, $icon, $tone])
            @php
                [$skin, $iconSkin] = $skins[$label];
                $solid = $label === 'Kunjungan Hari Ini';
            @endphp
            <div class="rounded-2xl p-5 flex items-center gap-4 {{ $skin }}">
                <span class="w-14 h-14 shrink-0 rounded-full flex items-center justify-center {{ $iconSkin }}">{{ $svg($icon, 'w-7 h-7') }}</span>
                <div class="min-w-0">
                    <div class="text-xs {{ $solid ? 'text-white/90' : 'text-slate-600' }}">{{ $label }}</div>
                    <div class="text-2xl font-extrabold tabular-nums {{ $icon === 'clock' && $overdueLoans > 0 ? 'text-rose-600' : '' }}">{{ $value }}</div>
                    <div class="text-[11px] {{ $solid ? 'text-white/80' : 'text-slate-500' }}">{{ $note }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <section class="{{ $box }}">
            <div class="flex items-center justify-between gap-3"><h2 class="font-bold">Batas Waktu Peminjaman</h2><a href="{{ route('loans.index') }}" class="{{ $more }}">Lihat semua &rarr;</a></div>
            <div class="mt-3 divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse ($dueSoonLoans as $item)
                    @php
                        $due = $item->due_date;
                        $daysLeft = $due ? (int) now()->startOfDay()->diffInDays($due->copy()->startOfDay(), false) : null;
                        $bar = $daysLeft === null ? 0 : min(100, max(10, 100 - $daysLeft / 14 * 100));
                        $color = $daysLeft === null ? 'bg-slate-300' : ($daysLeft < 0 ? 'bg-rose-500' : ($daysLeft <= 2 ? 'bg-amber-400' : 'bg-emerald-500'));
                        $sisa = $daysLeft === null ? '-' : ($daysLeft < 0 ? abs($daysLeft).' hari lewat' : ($daysLeft === 0 ? 'Hari ini' : $daysLeft.' hari lagi'));
                        $search = mb_strtolower(implode(' ', [$item->loan?->member?->name, $item->loan?->member?->member_no, $item->bookCopy?->book?->title, $item->bookCopy?->inventory_number]));
                    @endphp
                    <div data-search="{{ $search }}" x-show="{{ $show }}" class="flex items-center gap-3 py-3">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">{{ $svg('books') }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between gap-2"><span class="text-xs font-medium truncate">{{ $item->bookCopy?->book?->title ?? '-' }}</span><span class="shrink-0 text-[11px] font-semibold">{{ $sisa }}</span></div>
                            <div class="mt-1.5 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full {{ $color }}" style="width: {{ $bar }}%"></div></div>
                            <div class="mt-1 text-[10px] text-slate-400 truncate">{{ $item->loan?->member?->name ?? '-' }} &middot; {{ $item->bookCopy?->inventory_number ?? '-' }} &middot; {{ $due?->translatedFormat('d M Y') ?? '-' }}</div>
                        </div>
                    </div>
                @empty
                    <p class="py-10 text-center text-xs text-slate-400">Tidak ada peminjaman aktif.</p>
                @endforelse
            </div>
        </section>

        <section class="{{ $box }}">
            <h2 class="font-bold">Ringkasan Sirkulasi</h2>
            <div class="relative mx-auto mt-6 w-44 h-44 rounded-full" style="background: {{ $ringBg }}">
                <div class="absolute inset-5 rounded-full bg-white flex flex-col items-center justify-center">
                    <span class="text-3xl font-extrabold tabular-nums">{{ $total }}</span>
                    <span class="text-[11px] text-slate-500">Total</span>
                </div>
            </div>
            <ul class="mt-6 space-y-3">
                @foreach ($donut as [$name, $n, $color])
                    <li class="flex items-center gap-3 text-xs"><span class="w-3 h-3 rounded-full" style="background: {{ $color }}"></span><span class="flex-1 text-slate-600">{{ $name }}</span><span class="font-semibold tabular-nums">{{ $n }}</span></li>
                @endforeach
            </ul>
        </section>

        <section class="{{ $box }}">
            <div class="flex items-center justify-between gap-3"><h2 class="font-bold">Pengadaan Buku</h2><a href="{{ route('procurement-requests.index') }}" class="{{ $more }}">Lihat semua &rarr;</a></div>
            <div class="mt-3 divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse ($recentProcurements as $pr)
                    <div data-search="{{ mb_strtolower(implode(' ', [$pr->number, $pr->title, $statusLabel($pr->status)])) }}" x-show="{{ $show }}" class="flex items-center gap-3 py-3">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center">{{ $svg('cart') }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-medium truncate">{{ $pr->title ?: $pr->number }}</div>
                            <div class="text-[10px] text-slate-400">{{ $pr->number }} &middot; {{ $pr->items_count }} item &middot; {{ $pr->needed_by?->translatedFormat('d M Y') ?? '-' }}</div>
                        </div>
                        <span class="shrink-0 px-2 py-1 rounded-lg ring-1 text-[10px] font-semibold {{ $statusBadge($pr->status) }}">{{ $statusLabel($pr->status) }}</span>
                    </div>
                @empty
                    <p class="py-10 text-center text-xs text-slate-400">Belum ada pengadaan.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        <section class="{{ $box }}">
            <div class="flex items-center justify-between gap-3"><h2 class="font-bold">Pengembalian Terbaru</h2><a href="{{ route('loan-items.index') }}" class="{{ $more }}">Lihat semua &rarr;</a></div>
            <div class="mt-4">
                @forelse ($recentReturns as $ret)
                    <div data-search="{{ mb_strtolower(implode(' ', [$ret->loan?->member?->name, $ret->loan?->member?->member_no, $ret->bookCopy?->book?->title, $ret->bookCopy?->inventory_number])) }}" x-show="{{ $show }}" class="relative flex gap-3 pb-6 last:pb-0">
                        @unless ($loop->last)<span class="absolute left-[7px] top-4 bottom-0 w-0.5 bg-slate-100"></span>@endunless
                        <span class="relative mt-0.5 w-4 h-4 shrink-0 rounded-full {{ $loop->first ? 'bg-emerald-500' : ($loop->iteration === 2 ? 'bg-sky-500' : 'bg-slate-400') }}"></span>
                        <span class="w-16 shrink-0 text-[11px] font-medium uppercase text-slate-500">{{ $ret->returned_at?->translatedFormat('d M') ?? '-' }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold truncate">{{ $ret->bookCopy?->book?->title ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $ret->loan?->member?->name ?? '-' }} &middot; {{ $ret->bookCopy?->inventory_number ?? '-' }}</div>
                        </div>
                        <span class="h-fit shrink-0 px-2.5 py-1.5 rounded-lg bg-slate-50 text-[10px] text-slate-600">{{ $ret->returnedBy?->name ?? '-' }}</span>
                    </div>
                @empty
                    <p class="py-10 text-center text-xs text-slate-400">Belum ada pengembalian.</p>
                @endforelse
            </div>
        </section>

        <section class="{{ $box }}">
            <div class="flex items-center justify-between gap-3"><h2 class="font-bold">Aktivitas Kunjungan</h2><a href="{{ route('visits.index') }}" class="{{ $more }}">Lihat semua &rarr;</a></div>
            <div class="mt-2 divide-y divide-slate-100">
                @forelse ($recentVisits as $visit)
                    @php $name = $visit->member?->name ?? $visit->visitor_name ?? '-'; @endphp
                    <div data-search="{{ mb_strtolower(implode(' ', [$name, $visit->member?->member_no, $visit->purpose, $visit->visitor_type])) }}" x-show="{{ $show }}" class="flex items-center gap-3 py-3">
                        <span class="w-10 h-10 shrink-0 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">{{ $svg('users') }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs"><span class="font-semibold">{{ $name }}</span> berkunjung</div>
                            <div class="text-[11px] text-slate-400 truncate">{{ $visit->purpose ?: '-' }} &middot; {{ $visit->member?->member_no ?? ($visit->visitor_type ?? 'Tamu') }}</div>
                        </div>
                        <span class="shrink-0 text-[10px] text-slate-400">{{ $visit->visited_at?->locale('id')->diffForHumans() ?? '-' }}</span>
                    </div>
                @empty
                    <p class="py-10 text-center text-xs text-slate-400">Belum ada kunjungan.</p>
                @endforelse
            </div>
        </section>
    </div>
        </div>
    </x-app-shell>
</x-app-layout>