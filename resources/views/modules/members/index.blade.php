@php
    $rows = $members->map(function ($member) {
        $kindValue = $member->kind?->value;

        return [
            'id' => $member->id,
            'name' => $member->name,
            'member_no' => $member->member_no,
            'kind' => $member->kind?->label() ?? (string) $member->kind,
            'kind_value' => $kindValue,
            'type' => $member->memberType?->name ?: '-',
            'class_name' => $member->class_name ?: '-',
            'nis_nip' => $member->nis_nip ?: '',
            'phone' => $member->phone ?: '-',
            'email' => $member->email ?: '',
            'is_active' => (bool) $member->is_active,
            'trashed' => $member->trashed(),
            'deleted_at' => $member->deleted_at?->format('d M Y H:i'),
            'edit_url' => route('members.edit', $member),
            'delete_url' => route('members.destroy', $member),
            'restore_url' => route('members.restore', $member),
            'show_url' => route('members.show', $member),
            'history_url' => route('members.history', $member),
            'search' => mb_strtolower(implode(' ', array_filter([
                $member->name,
                $member->member_no,
                $member->kind?->label(),
                $member->memberType?->name,
                $member->class_name,
                $member->nis_nip,
                $member->phone,
                $member->email,
            ]))),
        ];
    })->values()->all();
@endphp

<x-app-layout>
    <x-slot name="title">Anggota</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <script id="members-data" type="application/json">@json($rows)</script>

        <div x-data="{
            rows: JSON.parse(document.getElementById('members-data').textContent),
            query: '',
            sortKey: 'name',
            sortDir: 'asc',
            page: 1,
            perPage: 10,
            deleteOpen: false,
            deleteName: '',
            deleteAction: '',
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
            },
            kindClass(value) {
                return {
                    guru: 'bg-[#EEF2FF] text-[#4338CA]',
                    staf: 'bg-[#FEF3D6] text-[#8a5a10]',
                    kelompok: 'bg-[#FCE7F3] text-[#9D174D]',
                    siswa: 'bg-[#E8F6F1] text-[#23866F]',
                }[value] || 'bg-[#E8F6F1] text-[#23866F]';
            }
        }">
            <!-- Page header -->
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] text-[#606060]">Keanggotaan</p>
                    <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Anggota</h1>
                    <p class="mt-1 text-[12px] text-[#606060]">Model Member • {{ $total }} data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        Dashboard
                    </a>
                    <a href="{{ route('members.create') }}" class="inline-flex items-center rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                        Tambah Anggota
                    </a>
                </div>
            </div>

            <div class="mb-4 flex items-center gap-2">
                <a href="{{ route('members.index') }}" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[12px] font-medium {{ $view === 'active' ? 'border-[#C9402F] bg-[#fbeeeb] text-[#C9402F]' : 'border-[#d3d3d3] text-[#606060] hover:bg-[#f2f2f2]' }}">
                    Aktif <span class="rounded-full bg-white px-1.5 text-[10px]">{{ $activeCount }}</span>
                </a>
                <a href="{{ route('members.index', ['view' => 'trash']) }}" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[12px] font-medium {{ $view === 'trash' ? 'border-[#C9402F] bg-[#fbeeeb] text-[#C9402F]' : 'border-[#d3d3d3] text-[#606060] hover:bg-[#f2f2f2]' }}">
                    Terhapus <span class="rounded-full bg-white px-1.5 text-[10px]">{{ $trashedCount }}</span>
                </a>
            </div>

            <div class="max-w-7xl space-y-4">
                <!-- Datatable toolbar -->
                <div class="flex flex-col gap-2 rounded-xl border border-[#e5e5e5] bg-white p-3 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="member-search">Pencarian realtime</label>
                        <input id="member-search" type="text" x-model="query" @input="onSearch()" placeholder="Ketik nama, nomor anggota, kelas, kontak..." class="w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                    </div>
                    <div class="flex items-end gap-2">
                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="member-per-page">Baris</label>
                            <select id="member-per-page" x-model.number="perPage" @change="page = 1" class="rounded-lg border border-[#d8d8d8] bg-white py-2 px-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <button type="button" x-show="query !== ''" x-cloak @click="query = ''; onSearch()" class="rounded-lg border border-[#d3d3d3] px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Reset</button>
                    </div>
                </div>

                <!-- Datatable -->
                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar Anggota</h3>
                            <p class="text-[12px] text-[#606060]">Siswa, guru, staf, dan anggota kelompok.</p>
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
                                        <button type="button" @click="sort('name')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Anggota <span class="text-[9px] text-[#909090]" x-text="sortMark('name')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('kind')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Kategori <span class="text-[9px] text-[#909090]" x-text="sortMark('kind')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('type')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Jenis <span class="text-[9px] text-[#909090]" x-text="sortMark('type')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('class_name')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Kelas / NIS <span class="text-[9px] text-[#909090]" x-text="sortMark('class_name')"></span></button>
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">
                                        <button type="button" @click="sort('phone')" class="inline-flex items-center gap-1 hover:text-[#0f0f0f]">Kontak <span class="text-[9px] text-[#909090]" x-text="sortMark('phone')"></span></button>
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
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" :class="kindClass(row.kind_value)" x-text="row.kind"></span>
                                        </td>
                                        <td class="px-4 py-2.5 text-[#0f0f0f]" x-text="row.type"></td>
                                        <td class="px-4 py-2.5">
                                            <div class="text-[#0f0f0f]" x-text="row.class_name"></div>
                                            <div class="font-mono text-[10px] text-[#909090]" x-show="row.nis_nip !== ''" x-text="row.nis_nip"></div>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="text-[#0f0f0f]" x-text="row.phone"></div>
                                            <div class="text-[10px] text-[#909090]" x-show="row.email !== ''" x-text="row.email"></div>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <template x-if="row.trashed">
                                                <div>
                                                    <span class="inline-flex rounded-full bg-[#fdf2f1] px-2 py-0.5 text-[10px] font-medium text-[#c0392b]">Dihapus</span>
                                                    <div class="mt-1 text-[10px] text-[#909090]" x-text="row.deleted_at"></div>
                                                </div>
                                            </template>
                                            <template x-if="!row.trashed">
                                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" :class="row.is_active ? 'bg-[#E8F6F1] text-[#23866F]' : 'bg-gray-100 text-gray-600'" x-text="row.is_active ? 'Aktif' : 'Nonaktif'"></span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <template x-if="row.trashed">
                                                <form :action="row.restore_url" method="POST" class="flex justify-end">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-[#bfe3d5] bg-[#E8F6F1] px-2.5 py-1.5 text-[11px] font-medium text-[#23866F] hover:bg-[#d9efe7]">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1018 0 9 9 0 00-18 0zm9-5v10m-5-5h10"/></svg>
                                                        Pulihkan
                                                    </button>
                                                </form>
                                            </template>
                                            <template x-if="!row.trashed">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <a :href="row.show_url" class="inline-flex items-center rounded-lg border border-[#d3d3d3] px-2 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]" title="Lihat detail">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    </a>
                                                    <a :href="row.edit_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                                        Edit
                                                    </a>
                                                    <button type="button" @click="deleteOpen = true; deleteName = row.name; deleteAction = row.delete_url" class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-2.5 py-1.5 text-[11px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.2v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="totalFiltered === 0">
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <div class="text-[13px] font-medium text-[#0f0f0f]" x-text="query !== '' ? 'Tidak ada hasil' : 'Belum ada anggota'"></div>
                                        <div class="mt-1 text-[12px] text-[#606060]" x-text="query !== '' ? 'Coba kata kunci lain.' : 'Daftarkan anggota perpustakaan untuk memulai.'"></div>
                                        <a x-show="query === ''" href="{{ route('members.create') }}" class="mt-4 inline-flex items-center rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">Tambah Anggota</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Datatable footer -->
                    <div class="flex flex-col gap-2 border-t border-[#e5e5e5] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-[#606060]">
                            Menampilkan
                            <span class="font-medium text-[#0f0f0f]" x-text="rangeStart"></span>–<span class="font-medium text-[#0f0f0f]" x-text="rangeEnd"></span>
                            dari
                            <span class="font-medium text-[#0f0f0f]" x-text="totalFiltered"></span> anggota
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

            <!-- Delete confirmation modal -->
            <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-black/45" @click="deleteOpen = false"></div>
                <div x-show="deleteOpen" x-transition @keydown.escape.window="deleteOpen = false" class="relative w-full max-w-sm rounded-2xl border border-[#e5e5e5] bg-white p-6 shadow-2xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#fdf2f1] text-[#c0392b]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.2v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Hapus anggota?</h3>
                            <p class="mt-1 text-[12px] text-[#606060]">Anggota <span class="font-medium text-[#0f0f0f]" x-text="deleteName"></span> akan dihapus. Riwayat pinjam tetap tersimpan.</p>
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
