@php
    $photoUrl = $member->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($member->photo_path) : ($member->avatar_url ?: null);
    $memberSince = $member->created_at?->translatedFormat('d M Y');
    $expiresLabel = $member->membership_expires_at?->translatedFormat('d M Y') ?? 'Tidak ditentukan';
    $expired = $member->membership_expires_at && $member->membership_expires_at->isPast();
    $barcodeValue = $member->barcode ?: $member->member_no;
    $barcodeBars = [];
    if ($barcodeValue) {
        foreach (str_split((string) $barcodeValue) as $char) {
            $seed = ord($char);
            for ($i = 0; $i < 3; $i++) {
                $barcodeBars[] = max(1, ($seed >> ($i * 2)) & 3);
            }
        }
        $barcodeBars = array_slice($barcodeBars, 0, 54);
    }
    $initials = collect(explode(' ', trim($member->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $school = \App\Models\SchoolProfile::query()->first();
    $schoolName = $school?->name ?: config('app.name', 'Perpustakaan');
    $logo = $school?->logo_path;
    $schoolLogo = $logo
        ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://', '/'])
            ? $logo
            : (\Illuminate\Support\Str::startsWith($logo, ['storage/', 'assets/', 'images/'])
                ? asset($logo)
                : asset('storage/' . ltrim(preg_replace('#^public/#', '', $logo), '/'))))
        : null;

    $stats = [
        'visits' => $member->visits()->count(),
        'loans' => $member->loans()->count(),
        'active' => $member->loans()
            ->whereIn('status', [\App\Enums\LoanStatus::Dipinjam->value, \App\Enums\LoanStatus::Terlambat->value])
            ->count(),
        'returns' => \App\Models\LoanItem::query()
            ->whereHas('loan', fn ($query) => $query->where('member_id', $member->id))
            ->whereNotNull('returned_at')
            ->count(),
    ];

    $recentVisits = $member->visits()->with('recorder')->latest('visited_at')->limit(5)->get();
    $recentLoans = $member->loans()->with(['items.bookCopy.book', 'user'])->latest('loan_date')->limit(5)->get();
    $historyUrl = ($portal ?? 'admin') === 'member'
        ? route('member.history.index')
        : route('members.history', $member);
@endphp

{{-- Print Styles khusus ukuran kartu CR80 / ID-1 (85.60 x 53.98 mm) --}}
<style>
    @media print {
        @page {
            size: 85.60mm 53.98mm;
            margin: 0;
        }
        body * {
            visibility: hidden !important;
        }
        #library-card-print-area,
        #library-card-print-area * {
            visibility: visible !important;
        }
        #library-card-print-area {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 85.60mm !important;
            height: 53.98mm !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

{{-- Main Content Grid --}}
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Kolom Kiri: Preview Kartu & Aksi Cetak/Unduh --}}
    <div class="space-y-4 lg:col-span-5 xl:col-span-4">
        <div class="rounded-2xl border border-[#e6e6e6] bg-white p-4 shadow-sm lg:sticky lg:top-6">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-[13px] font-bold text-[#1C1917]">Kartu Perpustakaan</h2>
                    <p class="text-[11px] text-[#78716C]">Standar CR80 85,60 × 53,98 mm</p>
                </div>
                <span class="rounded-md bg-stone-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-stone-600">ID-1</span>
            </div>

            <div class="overflow-hidden rounded-xl bg-orange-50/60 p-2">
                <div
                    id="library-card-print-area"
                    class="relative mx-auto flex w-full flex-col justify-between overflow-hidden rounded-[10px] text-white shadow-lg"
                    style="aspect-ratio: 85.60 / 53.98; background: linear-gradient(135deg, #FB923C 0%, #EA580C 52%, #C2410C 100%);"
                >
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-[3px]" style="background: linear-gradient(90deg, #FEF08A 0%, #FDBA74 50%, #FFFFFF 100%);"></div>
                    <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/20 blur-xl"></div>
                    <div class="pointer-events-none absolute -bottom-12 -left-10 h-32 w-32 rounded-full bg-black/10"></div>
                    <div class="pointer-events-none absolute inset-0 opacity-[0.08]" style="background-image: linear-gradient(rgba(255,255,255,0.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.6) 1px, transparent 1px); background-size: 14px 14px;"></div>

                    {{-- Header --}}
                    <div class="relative flex items-start justify-between gap-2 px-3.5 pt-3">
                        <div class="flex min-w-0 items-center gap-2">
                            @if ($schoolLogo)
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white/90 ring-1 ring-white/40">
                                    <img src="{{ $schoolLogo }}" alt="{{ $schoolName }}" crossorigin="anonymous" class="h-full w-full object-contain p-0.5">
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-[7px] font-bold uppercase leading-[1.3] tracking-[0.2em] text-orange-100">Kartu Anggota</div>
                                <div class="pb-0.5 text-[11px] font-bold leading-[1.3] tracking-tight text-white">{{ $schoolName }}</div>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-white/20 px-2 py-0.5 text-[7.5px] font-semibold uppercase tracking-wider text-white ring-1 ring-white/30">
                            {{ $member->kind?->label() ?? 'Anggota' }}
                        </span>
                    </div>

                    {{-- Body --}}
                    <div class="relative flex items-center gap-3 px-3.5 py-1.5">
                        <div class="h-14 w-11 shrink-0 overflow-hidden rounded-md bg-white/15 ring-1 ring-white/40">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $member->name }}" crossorigin="anonymous" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-orange-400 to-orange-700 text-[12px] font-bold text-white">
                                    {{ $initials ?: 'AG' }}
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="pb-0.5 text-[13px] font-bold leading-[1.3] text-white">{{ $member->name }}</div>
                            <div class="font-mono text-[9px] font-medium leading-[1.3] tracking-wide text-orange-100">{{ $member->member_no }}</div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[7.5px] leading-[1.3] text-white/85">
                                @if ($member->nis_nip)
                                    <span>ID: <strong class="text-white">{{ $member->nis_nip }}</strong></span>
                                @endif
                                @if ($member->class_name)
                                    <span>Kelas: <strong class="text-white">{{ $member->class_name }}</strong></span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Footer & Barcode --}}
                    <div class="relative flex items-end justify-between gap-2 border-t border-white/20 bg-black/15 px-3.5 py-2">
                        <div>
                            <div class="text-[6.5px] uppercase leading-[1.3] tracking-widest text-orange-100/90">Terdaftar</div>
                            <div class="text-[8.5px] font-semibold leading-[1.3] text-white">{{ $memberSince ?? '-' }}</div>
                        </div>

                        <div class="shrink-0 rounded bg-white px-2 pb-1 pt-1 text-center shadow-sm">
                            @if (count($barcodeBars))
                                <div class="flex h-4 items-stretch justify-center gap-[1px] overflow-hidden">
                                    @foreach ($barcodeBars as $width)
                                        <span class="bg-[#1C1917]" style="width: {{ $width === 3 ? 2 : 1 }}px"></span>
                                    @endforeach
                                </div>
                                <div class="mt-1 font-mono text-[6.5px] font-semibold leading-[1.2] tracking-[0.08em] text-[#1C1917]">
                                    {{ $barcodeValue }}
                                </div>
                            @else
                                <div class="px-2 py-1 font-mono text-[7px] text-stone-500">NO BARCODE</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-2.5">
                <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#EA580C] px-3 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#C2410C]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                    Cetak Kartu
                </button>
                <button type="button" id="btn-download-card" onclick="downloadLibraryCard('{{ \Illuminate\Support\Str::slug($member->member_no . '-' . $member->name) }}')" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#EA580C] bg-orange-50 px-3 py-2 text-[12px] font-semibold text-[#C2410C] transition hover:bg-[#EA580C] hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    <span>Unduh PNG</span>
                </button>
            </div>

            <p class="mt-2.5 text-center text-[10px] text-[#78716C]">Saat mencetak, aktifkan opsi <strong>Background graphics</strong> dan pilih skala <strong>100%</strong>.</p>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-7 xl:col-span-8">
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-2xl border border-[#e6e6e6] bg-white p-4 shadow-sm">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="mt-3 text-[24px] font-bold leading-none text-[#1C1917]">{{ $stats['visits'] }}</div>
                <div class="mt-1 text-[11px] font-medium text-[#78716C]">Kunjungan</div>
            </div>
            <div class="rounded-2xl border border-[#e6e6e6] bg-white p-4 shadow-sm">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <div class="mt-3 text-[24px] font-bold leading-none text-[#1C1917]">{{ $stats['loans'] }}</div>
                <div class="mt-1 text-[11px] font-medium text-[#78716C]">Peminjaman</div>
            </div>
            <div class="rounded-2xl border border-[#e6e6e6] bg-white p-4 shadow-sm">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="mt-3 text-[24px] font-bold leading-none text-[#1C1917]">{{ $stats['active'] }}</div>
                <div class="mt-1 text-[11px] font-medium text-[#78716C]">Dipinjam</div>
            </div>
            <div class="rounded-2xl border border-[#e6e6e6] bg-white p-4 shadow-sm">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="mt-3 text-[24px] font-bold leading-none text-[#1C1917]">{{ $stats['returns'] }}</div>
                <div class="mt-1 text-[11px] font-medium text-[#78716C]">Dikembalikan</div>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#e6e6e6] bg-white shadow-sm">
            <div class="border-b border-[#efefef] px-5 py-4">
                <h3 class="text-[14px] font-bold text-[#1C1917]">Informasi Anggota</h3>
                <p class="text-[12px] text-[#78716C]">Data keanggotaan, identitas, kode kartu, dan kontak.</p>
            </div>

            <div class="grid gap-x-6 gap-y-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Jenis Anggota</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->memberType?->name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Kategori</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->kind?->label() ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Jenis Kelamin</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->gender === 'L' ? 'Laki-laki' : ($member->gender === 'P' ? 'Perempuan' : '-') }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">NIS / NIP</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->nis_nip ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Kelas</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->class_name ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Terdaftar</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $memberSince ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Berlaku Sampai</div>
                    <div class="mt-1 text-[13px] font-semibold {{ $expired ? 'text-[#C9402F]' : 'text-[#1C1917]' }}">{{ $expiresLabel }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">No. HP</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->phone ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Email</div>
                    <div class="mt-1 truncate text-[13px] font-semibold text-[#1C1917]" title="{{ $member->email }}">{{ $member->email ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">RFID UID</div>
                    <div class="mt-1 font-mono text-[13px] font-semibold text-[#1C1917]">{{ $member->rfid_uid ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Barcode</div>
                    <div class="mt-1 font-mono text-[13px] font-semibold text-[#1C1917]">{{ $member->barcode ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Token QR</div>
                    <div class="mt-1 truncate font-mono text-[13px] font-semibold text-[#1C1917]" title="{{ $member->qr_token }}">{{ $member->qr_token ?: '-' }}</div>
                </div>
                <div class="sm:col-span-2">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Alamat</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->address ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Kontak Penanggung Jawab</div>
                    <div class="mt-1 text-[13px] font-semibold text-[#1C1917]">{{ $member->contact_person ?: '-' }}</div>
                </div>
                @if ($member->notes)
                    <div class="sm:col-span-2 xl:col-span-3">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A8A29E]">Catatan</div>
                        <div class="mt-1 whitespace-pre-line rounded-xl bg-stone-50 p-3 text-[13px] font-medium text-[#1C1917]">{{ $member->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="overflow-hidden rounded-2xl border border-[#e6e6e6] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efefef] px-5 py-3.5">
                    <div>
                        <h3 class="text-[14px] font-bold text-[#1C1917]">Kunjungan Terakhir</h3>
                        <p class="text-[11px] text-[#78716C]">5 kunjungan terbaru</p>
                    </div>
                    <a href="{{ $historyUrl }}?tab=kunjungan" class="text-[11px] font-semibold text-[#C9402F] hover:underline">Lihat semua</a>
                </div>
                @forelse ($recentVisits as $visit)
                    <div class="flex items-start justify-between gap-3 border-b border-[#f5f5f5] px-5 py-3 last:border-0">
                        <div class="min-w-0">
                            <div class="truncate text-[12px] font-semibold text-[#1C1917]">{{ $visit->purpose ?: ($visit->visitor_type ?: 'Kunjungan') }}</div>
                            <div class="mt-0.5 text-[11px] text-[#78716C]">
                                {{ $visit->visited_at?->translatedFormat('d M Y H:i') ?? $visit->visit_date?->translatedFormat('d M Y') }}
                                @if ($visit->class_name) - {{ $visit->class_name }} @endif
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-medium text-stone-600">{{ $visit->method?->label() ?? '-' }}</span>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-[12px] text-[#A8A29E]">Belum ada kunjungan.</div>
                @endforelse
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#e6e6e6] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efefef] px-5 py-3.5">
                    <div>
                        <h3 class="text-[14px] font-bold text-[#1C1917]">Peminjaman Terakhir</h3>
                        <p class="text-[11px] text-[#78716C]">5 transaksi terbaru</p>
                    </div>
                    <a href="{{ $historyUrl }}?tab=peminjaman" class="text-[11px] font-semibold text-[#C9402F] hover:underline">Lihat semua</a>
                </div>
                @forelse ($recentLoans as $loan)
                    @php
                        $statusValue = $loan->status?->value ?? (string) $loan->status;
                        $statusClass = match ($statusValue) {
                            'dipinjam' => 'bg-indigo-50 text-indigo-700',
                            'dikembalikan' => 'bg-emerald-50 text-emerald-700',
                            'terlambat' => 'bg-amber-50 text-amber-800',
                            'hilang' => 'bg-rose-50 text-rose-700',
                            default => 'bg-stone-100 text-stone-600',
                        };
                    @endphp
                    <div class="flex items-start justify-between gap-3 border-b border-[#f5f5f5] px-5 py-3 last:border-0">
                        <div class="min-w-0">
                            <div class="font-mono text-[12px] font-semibold text-[#1C1917]">{{ $loan->loan_no }}</div>
                            <div class="mt-0.5 text-[11px] text-[#78716C]">
                                {{ $loan->loan_date?->translatedFormat('d M Y') }} - {{ $loan->items->count() }} buku
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusClass }}">{{ $loan->status?->label() ?? ucfirst($statusValue) }}</span>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-[12px] text-[#A8A29E]">Belum ada peminjaman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
    async function downloadLibraryCard(filename) {
        const card = document.getElementById('library-card-print-area');
        const btn = document.getElementById('btn-download-card');
        const label = btn.querySelector('span');
        const originalText = label.textContent;

        try {
            btn.disabled = true;
            label.textContent = 'Memproses...';

            const canvas = await html2canvas(card, {
                scale: 4,
                useCORS: true,
                backgroundColor: null,
                logging: false
            });

            const link = document.createElement('a');
            link.download = `kartu-${filename || 'anggota'}.png`;
            link.href = canvas.toDataURL('image/png', 1.0);
            link.click();
        } catch (e) {
            console.error(e);
            alert('Gagal mengunduh kartu. Gunakan tombol Cetak Kartu -> Simpan sebagai PDF.');
        } finally {
            btn.disabled = false;
            label.textContent = originalText;
        }
    }
</script>