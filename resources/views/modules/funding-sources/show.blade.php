@php
    $conditionStyles = [
        'baik' => 'bg-[#E7F5F0] text-[#23866F]',
        'rusak' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
    ];
    $locationStyles = [
        'di_rak' => 'bg-[#E7F5F0] text-[#23866F]',
        'dipinjam' => 'bg-[#E8EEFB] text-[#2f5fb3]',
        'ditahan' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'perbaikan' => 'bg-[#FEF3D6] text-[#8a5a10]',
        'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
        'usulan_hapus' => 'bg-gray-100 text-gray-600',
        'dihapus' => 'bg-gray-100 text-gray-600',
    ];
    $details = collect([
        ['Kode', $fundingSource->code ?: '-'],
        ['Nama', $fundingSource->name],
        ['Tahun Anggaran', $fundingSource->fiscal_year ?: 'Tidak ditentukan'],
        ['Total Eksemplar', $stats['total'].' unit'],
        ['Ditambahkan', $fundingSource->created_at?->translatedFormat('d M Y H:i') ?? '-'],
        ['Diperbarui', $fundingSource->updated_at?->translatedFormat('d M Y H:i') ?? '-'],
    ]);
@endphp

<x-app-layout>
    <x-slot name="title">{{ $fundingSource->name }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Sumber Dana</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $fundingSource->name }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">
                    {{ $fundingSource->code ?: 'Tanpa kode' }}
                    @if ($fundingSource->fiscal_year) &middot; Tahun Anggaran {{ $fundingSource->fiscal_year }} @endif
                    &middot; {{ $fundingSource->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('funding-sources.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('funding-sources.edit', $fundingSource) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="max-w-7xl space-y-5">
            <div class="grid gap-5 lg:grid-cols-3">
                <div class="relative overflow-hidden rounded-2xl text-white shadow-[0_14px_34px_-14px_rgba(35,134,111,0.75)]" style="background: linear-gradient(135deg, #23866F 0%, #1B6B58 55%, #124A3D 100%);">
                    <div class="pointer-events-none absolute -right-12 -top-14 h-44 w-44 rounded-full bg-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-12 h-48 w-48 rounded-full bg-black/10"></div>
                    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 16px 16px;"></div>

                    <div class="relative flex h-full flex-col justify-between p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 ring-1 ring-white/25">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <div class="text-[9px] font-semibold uppercase tracking-[0.18em] text-white/65">Sumber Dana</div>
                                    <div class="text-[12px] font-semibold leading-tight">Perpustakaan SIMPUS</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold text-white ring-1 ring-white/20">
                                <span class="h-1.5 w-1.5 rounded-full {{ $fundingSource->is_active ? 'bg-emerald-300' : 'bg-white/60' }}"></span>
                                {{ $fundingSource->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <div class="mt-5">
                            <div class="truncate font-mono text-[11px] text-white/75">{{ $fundingSource->code ?: 'TANPA-KODE' }}</div>
                            <div class="mt-1 text-[18px] font-bold leading-tight">{{ $fundingSource->name }}</div>
                            <div class="mt-1 text-[12px] text-white/75">Tahun Anggaran {{ $fundingSource->fiscal_year ?: '-' }}</div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 border-t border-white/15 pt-3">
                            <div>
                                <div class="text-[9px] uppercase tracking-wider text-white/55">Eksemplar</div>
                                <div class="text-[14px] font-semibold">{{ $stats['total'] }} unit</div>
                            </div>
                            <div>
                                <div class="text-[9px] uppercase tracking-wider text-white/55">Nilai Pengadaan</div>
                                <div class="text-[14px] font-semibold">Rp {{ number_format($stats['value'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:col-span-2">
                    <div class="rounded-2xl border border-[#e5e5e5] bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-medium text-[#606060]">Total Eksemplar</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E7F5F0] text-[#23866F]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </span>
                        </div>
                        <div class="mt-2 text-[24px] font-bold leading-none tracking-tight text-[#0f0f0f]">{{ $stats['total'] }}</div>
                        <div class="mt-1.5 text-[11px] text-[#909090]">unit dibiayai</div>
                    </div>
                    <div class="rounded-2xl border border-[#e5e5e5] bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-medium text-[#606060]">Tersedia</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </div>
                        <div class="mt-2 text-[24px] font-bold leading-none tracking-tight text-[#0f0f0f]">{{ $stats['available'] }}</div>
                        <div class="mt-1.5 text-[11px] text-[#909090]">di rak</div>
                    </div>
                    <div class="rounded-2xl border border-[#e5e5e5] bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-medium text-[#606060]">Dipinjam</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            </span>
                        </div>
                        <div class="mt-2 text-[24px] font-bold leading-none tracking-tight text-[#0f0f0f]">{{ $stats['borrowed'] }}</div>
                        <div class="mt-1.5 text-[11px] text-[#909090]">sedang dipinjam</div>
                    </div>
                    <div class="rounded-2xl border border-[#e5e5e5] bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-medium text-[#606060]">Nilai Pengadaan</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#FEF3D6] text-[#8a5a10]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </div>
                        <div class="mt-2 text-[18px] font-bold leading-none tracking-tight text-[#0f0f0f]">Rp {{ number_format($stats['value'], 0, ',', '.') }}</div>
                        <div class="mt-1.5 text-[11px] text-[#909090]">total harga eksemplar</div>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm">
                <div class="border-b border-[#e5e5e5] px-4 py-3 sm:px-5">
                    <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Informasi Sumber Dana</h2>
                    <p class="text-[12px] text-[#606060]">Identitas dan status pencatatan.</p>
                </div>
                <div class="grid grid-cols-1 gap-px bg-[#efefef] sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($details as [$label, $value])
                        <div class="bg-white px-4 py-3">
                            <div class="text-[10px] uppercase tracking-wide text-[#909090]">{{ $label }}</div>
                            <div class="mt-0.5 text-[12px] font-medium text-[#0f0f0f]">{{ $value }}</div>
                        </div>
                    @endforeach
                    <div class="bg-white px-4 py-3">
                        <div class="text-[10px] uppercase tracking-wide text-[#909090]">Status</div>
                        <div class="mt-1">
                            <span class="rounded-md px-2 py-0.5 text-[10px] font-medium {{ $fundingSource->is_active ? 'bg-[#E7F5F0] text-[#23866F]' : 'bg-gray-100 text-gray-600' }}">{{ $fundingSource->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                    </div>
                    <div class="bg-white px-4 py-3 sm:col-span-2 lg:col-span-3">
                        <div class="text-[10px] uppercase tracking-wide text-[#909090]">Deskripsi</div>
                        <p class="mt-1 whitespace-pre-line text-[12px] leading-relaxed text-[#606060]">{{ $fundingSource->description ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#e5e5e5] bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3 sm:px-5">
                    <div>
                        <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Eksemplar Dibiayai</h2>
                        <p class="text-[12px] text-[#606060]">{{ $copies->count() }} unit menggunakan sumber dana ini.</p>
                    </div>
                    <a href="{{ route('book-copies.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#C9402F] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#b73728]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Tambah Eksemplar
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[11px] text-[#606060]">
                                <th class="px-4 py-2.5 font-medium">Buku</th>
                                <th class="px-4 py-2.5 font-medium">Inventaris</th>
                                <th class="px-4 py-2.5 font-medium">Rak</th>
                                <th class="px-4 py-2.5 font-medium">Kondisi</th>
                                <th class="px-4 py-2.5 font-medium">Lokasi</th>
                                <th class="px-4 py-2.5 font-medium">Tahun</th>
                                <th class="px-4 py-2.5 font-medium">Harga</th>
                                <th class="px-4 py-2.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse ($copies as $copy)
                                <tr class="align-top hover:bg-[#fafafa]">
                                    <td class="max-w-[260px] px-4 py-2.5">
                                        <a href="{{ route('books.show', $copy->book) }}" class="block truncate font-medium text-[#0f0f0f] hover:text-[#C9402F]" title="{{ $copy->book?->title }}">{{ $copy->book?->title ?? '-' }}</a>
                                        <div class="truncate text-[11px] text-[#606060]">{{ $copy->book?->author ?: 'Tanpa penulis' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <div class="font-mono text-[11px] font-medium text-[#0f0f0f]">{{ $copy->inventory_number }}</div>
                                        <div class="font-mono text-[10px] text-[#909090]">{{ $copy->barcode ?: '-' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">{{ $copy->shelf?->code ?: ($copy->book?->shelf?->code ?: '-') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-medium {{ $conditionStyles[$copy->condition?->value] ?? 'bg-gray-100 text-gray-600' }}">{{ $copy->condition?->label() ?? '-' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-medium {{ $locationStyles[$copy->location?->value] ?? 'bg-gray-100 text-gray-600' }}">{{ $copy->location?->label() ?? '-' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">{{ $copy->purchase_year ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ (float) $copy->purchase_price > 0 ? 'Rp '.number_format((float) $copy->purchase_price, 0, ',', '.') : '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <a href="{{ route('book-copies.edit', $copy) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada eksemplar</div>
                                        <div class="mt-1 text-[12px] text-[#606060]">Eksemplar yang memakai sumber dana ini akan tampil di sini.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
