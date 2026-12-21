<x-app-layout>
    <x-slot name="title">Sanksi Anggota</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div x-data="{ deleteOpen: false, deleteName: '', deleteAction: '' }">
            <!-- Page header -->
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Keanggotaan</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Sanksi Anggota</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model MemberSanction • {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('member-sanctions.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                        Catat Sanksi
                    </a>
                </div>
            </div>

            <div class="max-w-7xl space-y-4">
                <!-- Search -->
                <form method="GET" action="{{ route('member-sanctions.index') }}" class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#909090]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama anggota, nomor anggota, jenis, atau alasan..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 pl-9 pr-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#0f0f0f] px-4 py-2 text-[12px] font-medium text-white hover:bg-[#333]">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('member-sanctions.index') }}" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Table -->
                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Sanksi</h3>
                            <p class="text-[12px] text-[#606060]">Peringatan dan penghentian sementara anggota.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">CRUD aktif</span>
                    </div>

                    @if ($sanctions->isEmpty())
                        <div class="px-5 py-14 text-center">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.12 20.25h17.76a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.58 0z"/></svg>
                            </div>
                            <div class="text-[13px] font-medium text-[#0f0f0f]">{{ $search !== '' ? 'Tidak ada hasil' : 'Belum ada sanksi' }}</div>
                            <div class="mt-1 text-[12px] text-[#606060]">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Catat peringatan atau suspend anggota bila diperlukan.' }}</div>
                            @if ($search === '')
                                <a href="{{ route('member-sanctions.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Catat Sanksi</a>
                            @endif
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-[12px]">
                                <thead class="bg-[#fafafa]">
                                    <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Anggota</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Jenis</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Alasan</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Periode</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Status</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Dicatat</th>
                                        <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#efefef]">
                                    @foreach ($sanctions as $sanction)
                                        @php
                                            $isRevoked = $sanction->revoked_at !== null;
                                            $isExpired = ! $isRevoked && $sanction->ends_at && $sanction->ends_at->isPast();
                                            $statusLabel = $isRevoked ? 'Dicabut' : ($isExpired ? 'Berakhir' : 'Aktif');
                                            $statusClass = $isRevoked
                                                ? 'bg-gray-100 text-gray-600'
                                                : ($isExpired ? 'bg-[#FEF3D6] text-[#8a5a10]' : 'bg-[#E8F6F1] text-[#23866F]');
                                            $isSuspend = $sanction->type?->value === 'suspend';
                                        @endphp
                                        <tr class="align-top hover:bg-[#fafafa]">
                                            <td class="px-4 py-2.5">
                                                <div class="min-w-0">
                                                    <div class="font-medium text-[#0f0f0f]">{{ $sanction->member?->name ?? '-' }}</div>
                                                    <div class="font-mono text-[10px] text-[#909090]">{{ $sanction->member?->member_no }}</div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $isSuspend ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#FEF3D6] text-[#8a5a10]' }}">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $isSuspend ? 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636' : 'M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.47 14.14A1.5 1.5 0 003.12 20.25h17.76a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.58 0z' }}"/></svg>
                                                    {{ $sanction->type?->label() ?? $sanction->type }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2.5 text-[#0f0f0f]">{{ $sanction->reason ?: '-' }}</td>
                                            <td class="px-4 py-2.5 text-[#0f0f0f]">
                                                <div>{{ $sanction->starts_at?->translatedFormat('d M Y') ?? '-' }}</div>
                                                <div class="text-[10px] text-[#909090]">s.d. {{ $sanction->ends_at?->translatedFormat('d M Y') ?? 'tak ditentukan' }}</div>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium {{ $statusClass }}">{{ $statusLabel }}</span>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <div class="text-[#0f0f0f]">{{ $sanction->creator?->name ?? '-' }}</div>
                                                <div class="text-[10px] text-[#909090]">{{ $sanction->created_at?->translatedFormat('d M Y') }}</div>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <a href="{{ route('member-sanctions.edit', $sanction) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]" title="Edit">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                                        Edit
                                                    </a>
                                                    <button type="button"
                                                            @click="deleteOpen = true; deleteName = @js($sanction->member?->name ?? 'sanksi ini'); deleteAction = @js(route('member-sanctions.destroy', $sanction))"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]" title="Hapus">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                @if ($sanctions->hasPages())
                    <div class="pt-1">{{ $sanctions->links() }}</div>
                @endif
            </div>

            <!-- Delete confirmation modal -->
            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="deleteOpen = false"></div>
                <div x-show="deleteOpen" x-transition @keydown.escape.window="deleteOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus sanksi?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Catatan sanksi untuk <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus permanen.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button" @click="deleteOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
