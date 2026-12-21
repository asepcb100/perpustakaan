<x-app-layout>
    <x-slot name="title">Laporan Perpustakaan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @php
            $loanStatusBadge = function ($status) {
                $v = $status instanceof \BackedEnum ? $status->value : (string) $status;
                return match ($v) {
                    'dipinjam' => 'bg-[#eef4ff] text-[#3056a0]',
                    'dikembalikan' => 'bg-[#e9f7ee] text-[#1e7a3d]',
                    'terlambat' => 'bg-[#fdf2f1] text-[#c0392b]',
                    'hilang' => 'bg-[#f2f2f2] text-[#606060]',
                    default => 'bg-[#f2f2f2] text-[#606060]',
                };
            };
            $loanStatusLabel = fn ($status) => $status instanceof \BackedEnum && method_exists($status, 'label') ? $status->label() : ucfirst((string) $status);
            $procBadge = function ($status) {
                $v = $status instanceof \BackedEnum ? $status->value : (string) $status;
                return match ($v) {
                    'draft' => 'bg-[#f2f2f2] text-[#606060]',
                    'diajukan' => 'bg-[#E8EEFB] text-[#2f5fb3]',
                    'disetujui' => 'bg-[#E7F5F0] text-[#23866F]',
                    'ditolak', 'dibatalkan' => 'bg-[#fdf2f1] text-[#c0392b]',
                    'ditutup' => 'bg-[#FEF3D6] text-[#8a5a10]',
                    default => 'bg-[#f2f2f2] text-[#606060]',
                };
            };
            $procLabel = fn ($status) => $status instanceof \BackedEnum && method_exists($status, 'label') ? $status->label() : ucfirst((string) $status);
        @endphp

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Laporan</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Laporan Perpustakaan</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Rekap kunjungan, peminjaman, pengembalian, keterlambatan, dan pengadaan.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="mb-4 flex flex-col gap-3 rounded-xl border border-[#e5e5e5] bg-white p-4 sm:flex-row sm:items-end">
            <div>
                <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="from">Dari Tanggal</label>
                <input id="from" type="date" name="from" value="{{ $from }}" class="rounded-lg border border-[#d8d8d8] px-3 py-2 text-[12px] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="to">Sampai Tanggal</label>
                <input id="to" type="date" name="to" value="{{ $to }}" class="rounded-lg border border-[#d8d8d8] px-3 py-2 text-[12px] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-full bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Terapkan</button>
                <a href="{{ route('reports.index') }}" class="rounded-full border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</a>
            </div>
        </form>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-5 mb-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <p class="text-[11px] text-[#606060]">Kunjungan</p>
                <p class="mt-1 text-[24px] font-bold text-[#0f0f0f]">{{ number_format($visitTotal) }}</p>
                <p class="mt-1 text-[11px] text-[#909090]">Periode terpilih</p>
            </div>
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <p class="text-[11px] text-[#606060]">Peminjaman</p>
                <p class="mt-1 text-[24px] font-bold text-[#0f0f0f]">{{ number_format($loanTotal) }}</p>
                <p class="mt-1 text-[11px] text-[#909090]">Transaksi periode</p>
            </div>
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <p class="text-[11px] text-[#606060]">Pengembalian</p>
                <p class="mt-1 text-[24px] font-bold text-[#0f0f0f]">{{ number_format($returnedInRange) }}</p>
                <p class="mt-1 text-[11px] text-[#909090]">Item periode</p>
            </div>
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <p class="text-[11px] text-[#606060]">Terlambat</p>
                <p class="mt-1 text-[24px] font-bold {{ $overdueItems > 0 ? 'text-[#c0392b]' : 'text-[#0f0f0f]' }}">{{ number_format($overdueItems) }}</p>
                <p class="mt-1 text-[11px] text-[#909090]">Aktif saat ini</p>
            </div>
            <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                <p class="text-[11px] text-[#606060]">Pengadaan</p>
                <p class="mt-1 text-[24px] font-bold text-[#0f0f0f]">{{ number_format($procurementTotal) }}</p>
                <p class="mt-1 text-[11px] text-[#909090]">Pengajuan periode</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2 mb-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3 flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Laporan Peminjaman</h3>
                        <p class="text-[11px] text-[#606060]">Transaksi peminjaman pada periode terpilih.</p>
                    </div>
                    <a href="{{ route('loans.index') }}" class="text-[11px] font-medium text-[#C9402F] hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">No. Pinjam</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Anggota</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Tanggal</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium text-center">Item</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse($recentLoans as $loan)
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-4 py-2.5 font-mono text-[11px] text-[#0f0f0f]">{{ $loan->loan_no }}</td>
                                    <td class="px-4 py-2.5">
                                        <div class="font-medium text-[#0f0f0f]">{{ $loan->member?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-[#909090]">{{ $loan->member?->member_no ?? '' }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]">{{ $loan->loan_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-center text-[#0f0f0f]">{{ $loan->items_count }}</td>
                                    <td class="px-4 py-2.5"><span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $loanStatusBadge($loan->status) }}">{{ $loanStatusLabel($loan->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-[12px] text-[#909090]">Belum ada peminjaman pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3 flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Laporan Pengembalian</h3>
                        <p class="text-[11px] text-[#606060]">Buku yang dikembalikan pada periode terpilih.</p>
                    </div>
                    <a href="{{ route('loan-returns.index') }}" class="text-[11px] font-medium text-[#C9402F] hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Waktu Kembali</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Anggota</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Buku</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse($recentReturns as $item)
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]">{{ $item->returned_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td class="px-4 py-2.5">
                                        <div class="font-medium text-[#0f0f0f]">{{ $item->loan?->member?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-[#909090]">{{ $item->loan?->member?->member_no ?? '' }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $item->bookCopy?->book?->title ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-[#606060]">{{ $item->returnedBy?->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-[12px] text-[#909090]">Belum ada pengembalian pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2 mb-4">
            <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Buku Terlambat</h3>
                    <p class="text-[11px] text-[#606060]">Item aktif yang melewati batas waktu (saat ini).</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Anggota</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Buku</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Jatuh Tempo</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium text-right">Terlambat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse($overdueList as $item)
                                @php $days = $item->due_date ? (int) $item->due_date->diffInDays(now(), false) : 0; @endphp
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-4 py-2.5">
                                        <div class="font-medium text-[#0f0f0f]">{{ $item->loan?->member?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-[#909090]">{{ $item->loan?->member?->member_no ?? '' }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $item->bookCopy?->book?->title ?? '-' }}</td>
                                    <td class="px-4 py-2.5 whitespace-nowrap text-[#606060]">{{ $item->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-right"><span class="rounded-md bg-[#fdf2f1] px-2 py-0.5 text-[10px] font-semibold text-[#c0392b]">{{ $days }} hari</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-[12px] text-[#909090]">Tidak ada keterlambatan aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3 flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Laporan Pengadaan</h3>
                        <p class="text-[11px] text-[#606060]">Pengajuan pengadaan buku pada periode terpilih.</p>
                    </div>
                    <a href="{{ route('procurement-requests.index') }}" class="text-[11px] font-medium text-[#C9402F] hover:underline">Lihat semua</a>
                </div>
                <div class="px-4 py-3 border-b border-[#efefef] flex flex-wrap gap-2">
                    @foreach($procurementStatuses as $st)
                        @php $count = (int) ($procurementByStatus[$st->value] ?? 0); @endphp
                        <span class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[10px] {{ $procBadge($st) }}">
                            <span>{{ $st->label() }}</span>
                            <span class="font-semibold">{{ $count }}</span>
                        </span>
                    @endforeach
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-[12px]">
                        <thead class="bg-[#fafafa]">
                            <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                <th class="px-4 py-2.5 text-[11px] font-medium">Nomor / Judul</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Pemohon</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium text-center">Item</th>
                                <th class="px-4 py-2.5 text-[11px] font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efefef]">
                            @forelse($recentProcurements as $pr)
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-4 py-2.5">
                                        <div class="font-mono text-[11px] text-[#606060]">{{ $pr->number }}</div>
                                        <a href="{{ route('procurement-requests.show', $pr) }}" class="font-medium text-[#0f0f0f] hover:text-[#C9402F] hover:underline">{{ $pr->title }}</a>
                                    </td>
                                    <td class="px-4 py-2.5 text-[#606060]">{{ $pr->requester?->name ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-center text-[#0f0f0f]">{{ $pr->items_count }}</td>
                                    <td class="px-4 py-2.5"><span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $procBadge($pr->status) }}">{{ $procLabel($pr->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-[12px] text-[#909090]">Belum ada pengajuan pengadaan pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <div class="xl:col-span-2 rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Kunjungan per Hari</h3>
                    <p class="text-[11px] text-[#606060]">Jumlah kunjungan pada periode terpilih.</p>
                </div>
                <div class="p-4 space-y-2">
                    @forelse($visitsPerDay as $row)
                        @php $pct = round(($row->total / $maxVisit) * 100); @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-24 shrink-0 text-[11px] text-[#606060]">{{ \Carbon\Carbon::parse($row->visit_date)->translatedFormat('d M') }}</div>
                            <div class="flex-1 h-6 rounded bg-[#f2f2f2] overflow-hidden">
                                <div class="h-6 rounded bg-[#E8604F]" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="w-10 text-right text-[12px] font-medium text-[#0f0f0f]">{{ $row->total }}</div>
                        </div>
                    @empty
                        <p class="text-[12px] text-[#909090] py-6 text-center">Belum ada data kunjungan pada periode ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-[#e5e5e5] bg-white overflow-hidden">
                <div class="border-b border-[#e5e5e5] px-4 py-3">
                    <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Kunjungan per Tipe</h3>
                    <p class="text-[11px] text-[#606060]">Komposisi pengunjung.</p>
                </div>
                <div class="p-4 space-y-3">
                    @php $types = ['anggota' => 'Anggota', 'tamu' => 'Tamu', 'rombongan' => 'Rombongan']; @endphp
                    @foreach($types as $key => $label)
                        @php $val = (int) ($visitByType[$key] ?? 0); $pct = $visitTotal > 0 ? round(($val / $visitTotal) * 100) : 0; @endphp
                        <div>
                            <div class="flex items-center justify-between text-[12px] mb-1">
                                <span class="text-[#0f0f0f]">{{ $label }}</span>
                                <span class="text-[#606060]">{{ $val }} ({{ $pct }}%)</span>
                            </div>
                            <div class="h-2 rounded bg-[#f2f2f2] overflow-hidden">
                                <div class="h-2 rounded bg-[#C9402F]" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
