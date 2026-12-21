@php
    $tabMeta = [
        'kunjungan' => ['label' => 'Kunjungan', 'count' => $totals['visits']],
        'peminjaman' => ['label' => 'Peminjaman', 'count' => $totals['loans']],
        'pengembalian' => ['label' => 'Pengembalian', 'count' => $totals['returns']],
    ];
@endphp

<x-app-layout>
    <x-slot name="title">Riwayat {{ $member->name }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="max-w-7xl space-y-4">
            <!-- Page header -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="mb-1 text-[11px] text-[#606060]">Keanggotaan / Riwayat Anggota</p>
                    <h1 class="truncate text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $member->name }}</h1>
                    <p class="mt-1 font-mono text-[12px] text-[#606060]">{{ $member->member_no }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('members.show', $member) }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Detail Anggota
                    </a>
                    <a href="{{ route('members.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Daftar Anggota</a>
                </div>
            </div>

            <!-- Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($tabMeta as $key => $meta)
                    <a href="{{ route('members.history', $member) }}?tab={{ $key }}"
                       class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $tab === $key ? 'bg-[#0f0f0f] text-white' : 'border border-[#e5e5e5] bg-white text-[#0f0f0f] hover:bg-[#f7f7f7]' }}">
                        @if ($key === 'kunjungan')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif ($key === 'peminjaman')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        @else
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                        {{ $meta['label'] }}
                        <span class="rounded-full px-1.5 text-[10px] {{ $tab === $key ? 'bg-white/20 text-white' : 'bg-[#f2f2f2] text-[#606060]' }}">{{ $meta['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                @if ($tab === 'kunjungan')
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Data Kunjungan</h3>
                            <p class="text-[12px] text-[#606060]">Riwayat kunjungan anggota ke perpustakaan.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $totals['visits'] }} kunjungan</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tanggal</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tujuan</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Metode</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kelas</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Dicatat oleh</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @forelse ($visits as $visit)
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="whitespace-nowrap px-4 py-2.5">
                                            <div class="text-[#0f0f0f]">{{ $visit->visited_at?->translatedFormat('d M Y') ?? $visit->visit_date?->translatedFormat('d M Y') ?? '-' }}</div>
                                            <div class="text-[10px] text-[#909090]">{{ $visit->visited_at?->format('H:i') ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $visit->purpose ?: ($visit->visitor_type ?: '-') }}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="inline-flex rounded-full bg-[#f2f2f2] px-2 py-0.5 text-[10px] font-medium text-[#606060]">{{ $visit->method?->label() ?? '-' }}</span>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $visit->class_name ?: '-' }}</td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $visit->recorder?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-14 text-center">
                                            <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada kunjungan</div>
                                            <div class="mt-1 text-[12px] text-[#606060]">Kunjungan anggota akan tampil di sini.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($visits->hasPages())
                        <div class="border-t border-[#e5e5e5] px-4 py-3">{{ $visits->links() }}</div>
                    @endif
                @elseif ($tab === 'peminjaman')
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Data Peminjaman</h3>
                            <p class="text-[12px] text-[#606060]">Transaksi peminjaman anggota.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $totals['loans'] }} transaksi</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">No. Pinjam</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tanggal</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Jenis</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Status</th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Buku</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Petugas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @forelse ($loans as $loan)
                                    @php
                                        $statusValue = $loan->status?->value ?? (string) $loan->status;
                                        $statusClass = match ($statusValue) {
                                            'dipinjam' => 'bg-[#EEF2FF] text-[#4338CA]',
                                            'dikembalikan' => 'bg-[#E8F6F1] text-[#23866F]',
                                            'terlambat' => 'bg-[#FEF3D6] text-[#8a5a10]',
                                            'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $titles = $loan->items->map(fn ($item) => $item->bookCopy?->book?->title)->filter()->values();
                                    @endphp
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[#0f0f0f]">{{ $loan->loan_no }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $loan->loan_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $loan->loan_type ? ucfirst($loan->loan_type) : '-' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium {{ $statusClass }}">{{ $loan->status?->label() ?? ucfirst($statusValue) }}</span>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="text-[#0f0f0f]">{{ $titles->take(2)->implode(', ') ?: '-' }}</div>
                                            @if ($titles->count() > 2)
                                                <div class="text-[10px] text-[#909090]">+{{ $titles->count() - 2 }} buku lainnya</div>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $loan->user?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-14 text-center">
                                            <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada peminjaman</div>
                                            <div class="mt-1 text-[12px] text-[#606060]">Transaksi peminjaman anggota akan tampil di sini.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($loans->hasPages())
                        <div class="border-t border-[#e5e5e5] px-4 py-3">{{ $loans->links() }}</div>
                    @endif
                @else
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Data Pengembalian</h3>
                            <p class="text-[12px] text-[#606060]">Buku yang telah dikembalikan anggota.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">{{ $totals['returns'] }} pengembalian</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tanggal Kembali</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">No. Pinjam</th>
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Buku</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Jatuh Tempo</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kondisi</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Petugas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @forelse ($returns as $return)
                                    @php
                                        $condition = $return->return_condition;
                                        $conditionLabel = $condition ? ucfirst($condition) : '-';
                                        $conditionClass = match ($condition) {
                                            'baik' => 'bg-[#E8F6F1] text-[#23866F]',
                                            'rusak' => 'bg-[#FEF3D6] text-[#8a5a10]',
                                            'hilang' => 'bg-[#fdf2f1] text-[#c0392b]',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $return->returned_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[#0f0f0f]">{{ $return->loan?->loan_no ?? '-' }}</td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $return->bookCopy?->book?->title ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $return->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium {{ $conditionClass }}">{{ $conditionLabel }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $return->returnedBy?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-14 text-center">
                                            <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada pengembalian</div>
                                            <div class="mt-1 text-[12px] text-[#606060]">Buku yang dikembalikan akan tampil di sini.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($returns->hasPages())
                        <div class="border-t border-[#e5e5e5] px-4 py-3">{{ $returns->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
