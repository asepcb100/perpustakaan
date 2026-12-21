@php
    $rows = $members->map(function ($member) {
        return [
            'id' => $member->id,
            'name' => $member->name,
            'member_no' => $member->member_no,
            'email' => $member->email ?: '-',
            'phone' => $member->phone ?: '-',
            'origin' => $member->origin ?: '-',
            'created_at' => $member->created_at?->translatedFormat('d M Y H:i') ?: '-',
            'created_at_sort' => $member->created_at?->timestamp ?? 0,
            'show_url' => route('members.show', $member),
            'approve_url' => route('member-approvals.approve', $member),
            'reject_url' => route('member-approvals.reject', $member),
            'search' => mb_strtolower(implode(' ', array_filter([
                $member->name,
                $member->member_no,
                $member->email,
                $member->phone,
                $member->origin,
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Persetujuan Member</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="approvals-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('approvals-data').textContent),
            query: '',
            sortKey: 'created_at_sort',
            sortDir: 'desc',
            page: 1,
            perPage: 10,
            approveOpen: false,
            approveName: '',
            approveMemberNo: '',
            approveEmail: '',
            approveAction: '',
            rejectOpen: false,
            rejectName: '',
            rejectMemberNo: '',
            rejectEmail: '',
            rejectAction: '',
            rejectNote: '',
            get filtered() {
                const q = this.query.trim().toLowerCase();
                let data = this.rows;
                if (q) {
                    data = data.filter((row) => row.search.includes(q));
                }
                const dir = this.sortDir === 'asc' ? 1 : -1;
                const key = this.sortKey;
                return [...data].sort((a, b) => String(a[key]).localeCompare(String(b[key]), 'id', { numeric: true }) * dir);
            },
            get totalFiltered() {
                return this.filtered.length;
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.totalFiltered / this.perPage));
            },
            get paged() {
                const start = (this.page - 1) * this.perPage;
                return this.filtered.slice(start, start + this.perPage);
            },
            get rangeStart() {
                return this.totalFiltered === 0 ? 0 : (this.page - 1) * this.perPage + 1;
            },
            get rangeEnd() {
                return Math.min(this.page * this.perPage, this.totalFiltered);
            },
            sort(key) {
                if (this.sortKey === key) {
                    this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortKey = key;
                    this.sortDir = 'asc';
                }
                this.page = 1;
            },
            sortMark(key) {
                return this.sortKey === key ? (this.sortDir === 'asc' ? '▲' : '▼') : '';
            },
            onSearch() {
                this.page = 1;
            }
        }">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Keanggotaan</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Persetujuan Member</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model Member • {{ $total }} akun menunggu persetujuan</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        Dashboard
                    </a>
                    <a href="{{ route('members.index') }}" class="inline-flex items-center rounded-full bg-[#F5C46B] px-3.5 py-1.5 text-[12px] font-semibold text-slate-900 shadow-sm hover:bg-[#EDB04A]">
                        Kelola Anggota
                    </a>
                </div>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-xl border border-[#bfe6cf] bg-[#e9f7ee] px-4 py-2.5 text-[12px] font-medium text-[#1e7a3d]">{{ session('status') }}</div>
            @endif

            @error('rejection_note')
                <div class="mb-4 rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-2.5 text-[12px] font-medium text-[#c0392b]">{{ $message }}</div>
            @enderror

            <div class="max-w-7xl space-y-4">
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="approval-search">Pencarian realtime</label>
                        <input id="approval-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nama, email, nomor anggota, atau asal..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="approval-per-page">Baris</label>
                            <select id="approval-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <button type="button" x-show="query !== ''" x-cloak @click="query = ''; onSearch()" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</button>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Menunggu Persetujuan</h3>
                            <p class="text-[12px] text-[#606060]">Akun pengunjung yang baru mendaftar.</p>
                        </div>
                        <span class="rounded-md bg-[#f2f2f2] px-2.5 py-1 text-[10px] font-medium text-[#606060]">
                            <span x-text="totalFiltered"></span> hasil
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('name')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Pendaftar <span class="text-[9px] text-[#909090]" x-text="sortMark('name')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kontak</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Asal</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('created_at_sort')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Daftar <span class="text-[9px] text-[#909090]" x-text="sortMark('created_at_sort')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Status</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <template x-for="row in paged" :key="row.id">
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="px-4 py-2.5">
                                            <a :href="row.show_url" class="group block">
                                                <div class="font-medium text-[#0f0f0f] group-hover:text-[#C9402F]" x-text="row.name"></div>
                                                <div class="font-mono text-[10px] text-[#909090]" x-text="row.member_no"></div>
                                            </a>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="text-[#0f0f0f]" x-text="row.email"></div>
                                            <div class="text-[10px] text-[#909090]" x-text="row.phone"></div>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]" x-text="row.origin"></td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]" x-text="row.created_at"></td>
                                        <td class="px-4 py-2.5">
                                            <span class="inline-flex rounded-full bg-[#FEF3D6] px-2 py-0.5 text-[10px] font-medium text-[#8a5a10]">Menunggu</span>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]" title="Lihat detail">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                </a>
                                                <button type="button" @click="approveOpen = true; approveName = row.name; approveMemberNo = row.member_no; approveEmail = row.email; approveAction = row.approve_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#bfe6cf] bg-[#e9f7ee] px-2.5 py-1.5 text-[11px] font-medium text-[#1e7a3d] hover:bg-[#d9f0e2]">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    Setujui
                                                </button>
                                                <button type="button" @click="rejectOpen = true; rejectName = row.name; rejectMemberNo = row.member_no; rejectEmail = row.email; rejectAction = row.reject_url; rejectNote = ''" class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Tidak ada menunggu persetujuan'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Akun pengunjung yang baru mendaftar akan muncul di sini.'"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan
                            <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari
                            <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> akun
                        </p>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="page > 1 && page--" :disabled="page === 1" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                            <template x-for="n in totalPages" :key="n">
                                <button type="button" @click="page = n" :class="page === n ? 'bg-[#C9402F] text-white border-[#C9402F]' : 'bg-white text-[#0f0f0f] border-[#d3d3d3] hover:bg-[#f2f2f2]'" class="min-w-[30px] rounded-lg border px-2 py-1.5 text-[11px] font-medium" x-text="n"></button>
                            </template>
                            <button type="button" @click="page < totalPages && page++" :disabled="page === totalPages" class="rounded-lg border border-[#d3d3d3] px-3 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2] disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="approveOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="approveOpen = false"></div>
                <div x-show="approveOpen" x-transition @keydown.escape.window="approveOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#e9f7ee] text-[#1e7a3d]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Setujui pendaftaran?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Akun ini akan aktif dan dapat mengakses buku online.</p>
                        </div>
                    </div>
                    <div class="mt-4 space-y-1.5 rounded-xl border border-[#e5e5e5] bg-[#fafafa] px-4 py-3 text-[12px]">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">Nama</span>
                            <span class="text-right font-medium text-[#0f0f0f]" x-text="approveName"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">No. Anggota</span>
                            <span class="text-right font-mono text-[11px] text-[#0f0f0f]" x-text="approveMemberNo"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">Email</span>
                            <span class="text-right text-[#0f0f0f]" x-text="approveEmail"></span>
                        </div>
                    </div>
                    <form :action="approveAction" method="POST" class="mt-5">
                        @csrf
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" @click="approveOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                            <button type="submit" class="rounded-lg bg-[#1e7a3d] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#186632]">Ya, Setujui</button>
                        </div>
                    </form>
                </div>
            </div>

            <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="rejectOpen = false"></div>
                <div x-show="rejectOpen" x-transition @keydown.escape.window="rejectOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Tolak pendaftaran?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Berikan alasan penolakan untuk akun ini.</p>
                        </div>
                    </div>
                    <div class="mt-4 space-y-1.5 rounded-xl border border-[#e5e5e5] bg-[#fafafa] px-4 py-3 text-[12px]">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">Nama</span>
                            <span class="text-right font-medium text-[#0f0f0f]" x-text="rejectName"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">No. Anggota</span>
                            <span class="text-right font-mono text-[11px] text-[#0f0f0f]" x-text="rejectMemberNo"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[#606060]">Email</span>
                            <span class="text-right text-[#0f0f0f]" x-text="rejectEmail"></span>
                        </div>
                    </div>
                    <form :action="rejectAction" method="POST" class="mt-5">
                        @csrf
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="rejection-note">Alasan penolakan</label>
                        <input id="rejection-note" type="text" name="rejection_note" x-model="rejectNote" required maxlength="1000" placeholder="Contoh: data tidak lengkap" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        <div class="mt-5 flex items-center justify-end gap-2">
                            <button type="button" @click="rejectOpen = false" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                            <button type="submit" class="rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Ya, Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
