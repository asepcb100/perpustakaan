@php
    $schoolFooter = \App\Models\SchoolProfile::query()->first();
    $hoursWeek = $schoolFooter?->hours_week ?? $hours_week ?? [];
    $addressParts = array_filter([
        $schoolFooter->address ?? '',
        !empty($schoolFooter?->village) ? 'Kel. ' . $schoolFooter->village : '',
        !empty($schoolFooter?->district) ? 'Kec. ' . $schoolFooter->district : '',
        $schoolFooter->city ?? '',
        trim(($schoolFooter->province ?? '') . ' ' . ($schoolFooter->postal_code ?? '')),
    ]);
    $fullAddress = !empty($addressParts) ? implode(', ', $addressParts) : '-';
    $mapsUrl = $schoolFooter?->maps_url ?: ('https://www.google.com/maps/search/?api=1&query=' . urlencode(($schoolFooter->name ?? '') . ' ' . ($schoolFooter->city ?? '')));
    $logoFooter = $schoolFooter?->logo_path;
    $schoolLogoFooter = null;
    if (! empty($logoFooter)) {
        if (\Illuminate\Support\Str::startsWith($logoFooter, ['http://', 'https://', '/'])) {
            $schoolLogoFooter = $logoFooter;
        } elseif (\Illuminate\Support\Str::startsWith($logoFooter, ['storage/', 'assets/', 'images/'])) {
            $schoolLogoFooter = asset($logoFooter);
        } else {
            $schoolLogoFooter = asset('storage/'.preg_replace('#^public/#', '', $logoFooter));
        }
    }
@endphp

<footer class="bg-[#FAFAF8] border-t border-slate-200/80 text-slate-600 mt-auto">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 pt-12 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-10">
            <!-- Brand & Logo -->
            <div class="md:col-span-2 lg:col-span-5 space-y-4">
                <h4 class="font-extrabold text-slate-900 text-xl tracking-tight leading-snug">
                    {{ $schoolFooter?->short_name ?: ($schoolFooter?->name ?: 'Perpustakaan') }}
                </h4>
                <p class="text-xs sm:text-[13px] text-slate-500 leading-relaxed max-w-sm">
                    Akses koleksi buku digital dan informasi perpustakaan secara cepat, jelas, dan terpusat.
                </p>
                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    @if (!empty($schoolLogoFooter))
                        <img src="{{ $schoolLogoFooter }}" alt="Logo {{ $schoolFooter?->name ?: 'Perpustakaan' }}"
                             class="h-11 sm:h-12 w-auto object-contain bg-white border border-slate-200/80 rounded-xl px-2.5 py-1.5 shadow-sm">
                    @endif
                    <img src="{{ asset('assets/img/logo_perpustakaan_nasional.png') }}" alt="Perpustakaan Nasional Republik Indonesia"
                         class="h-11 sm:h-12 w-auto object-contain bg-white border border-slate-200/80 rounded-xl px-2.5 py-1.5 shadow-sm">
                    <img src="{{ asset('assets/img/logo_kemendikdasmen.png') }}" alt="Kementerian Pendidikan Dasar dan Menengah"
                         class="h-11 sm:h-12 w-auto object-contain bg-white border border-slate-200/80 rounded-xl px-2.5 py-1.5 shadow-sm">
                </div>
            </div>

            <!-- Tautan -->
            <div class="lg:col-span-2">
                <h5 class="text-xs font-bold uppercase tracking-[0.12em] text-slate-900 mb-4">Tautan</h5>
                <ul class="space-y-2.5 text-xs sm:text-[13px]">
                    <li><a href="{{ route('landing-page.index') }}" class="text-slate-600 hover:text-[#2563EB] transition">Beranda</a></li>
                    <li><a href="{{ route('landing-page.catalog') }}" class="text-slate-600 hover:text-[#2563EB] transition">Katalog</a></li>
                    <li><a href="{{ route('landing-page.profile') }}" class="text-slate-600 hover:text-[#2563EB] transition">Profil</a></li>
                    <li><a href="{{ route('member.dashboard') }}" class="text-slate-600 hover:text-[#2563EB] transition">Area Anggota</a></li>
                </ul>
            </div>

            <!-- Jam Layanan -->
            <div class="lg:col-span-2">
                <h5 class="text-xs font-bold uppercase tracking-[0.12em] text-slate-900 mb-4">Jam Layanan</h5>
                <ul class="space-y-2 text-xs">
                    @if (!empty($hoursWeek))
                        @foreach ($hoursWeek as $hw)
                            <li class="flex justify-between gap-2">
                                <span class="text-slate-500">{{ $hw['label'] ?? '' }}</span>
                                <span class="font-semibold text-slate-800 tabular-nums text-right">{{ $hw['time'] ?? '' }}</span>
                            </li>
                        @endforeach
                    @else
                        <li class="text-slate-600 font-medium">Senin–Jumat: 08:00–14:00</li>
                    @endif
                </ul>
            </div>

            <!-- Kontak -->
            <div class="lg:col-span-3">
                <h5 class="text-xs font-bold uppercase tracking-[0.12em] text-slate-900 mb-4">Kontak</h5>
                <div class="space-y-2 text-xs sm:text-[13px] leading-relaxed">
                    <p class="text-slate-600">{{ $fullAddress }}</p>
                    @if (!empty($schoolFooter?->phone))
                        <p>Tel: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $schoolFooter->phone) }}" class="font-medium text-slate-800 hover:text-[#2563EB] transition">{{ $schoolFooter->phone }}</a></p>
                    @endif
                    @if (!empty($schoolFooter?->email))
                        <p>Email: <a href="mailto:{{ $schoolFooter->email }}" class="font-medium text-slate-800 hover:text-[#2563EB] break-all transition">{{ $schoolFooter->email }}</a></p>
                    @endif
                    @if (!empty($schoolFooter?->maps_url))
                        <p class="pt-1">
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 font-semibold text-[#2563EB] hover:underline">
                                Buka Google Maps &rarr;
                            </a>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bar Copyright -->
        <div class="pt-6 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <p class="text-slate-500">&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">{{ $schoolFooter?->name ?: 'Perpustakaan' }}</span></p>
            <p class="text-slate-400">
                Developed by <a href="https://barakadigital.my.id/" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#2563EB] hover:underline">Baraka Digital</a>
            </p>
        </div>
    </div>
</footer>