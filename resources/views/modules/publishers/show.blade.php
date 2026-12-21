@php
    $meta = [
        ['Kota', $publisher->city ?: '-'],
        ['Telepon', $publisher->phone ?: '-'],
        ['Email', $publisher->email ?: '-'],
        ['Website', $publisher->website ?: '-'],
        ['Alamat', $publisher->address ?: '-'],
        ['Ditambahkan', $publisher->created_at?->translatedFormat('d M Y') ?? '-'],
    ];
@endphp

<x-app-layout>
    <x-slot name="title">{{ $publisher->name }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Katalog &amp; Koleksi / Penerbit</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $publisher->name }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Detail penerbit dan buku yang terkait.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('publishers.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
                <a href="{{ route('publishers.edit', $publisher) }}" class="inline-flex items-center gap-2 rounded-full bg-[#C9402F] px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897l12.682-12.68z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="max-w-7xl space-y-4">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <p class="text-[11px] text-[#606060]">Judul Buku</p>
                    <p class="mt-1 text-[20px] font-bold text-[#0f0f0f]">{{ $totalBooks }}</p>
                    <p class="text-[11px] text-[#909090]">buku terkait penerbit ini</p>
                </div>
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
                    <p class="text-[11px] text-[#606060]">Total Eksemplar</p>
                    <p class="mt-1 text-[20px] font-bold text-[#0f0f0f]">{{ $totalCopies }}</p>
                    <p class="text-[11px] text-[#909090]">eksemplar tercatat</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="rounded-xl border border-[#e5e5e5] bg-white p-4 lg:col-span-1">
                    <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Informasi</h3>
                    <dl class="mt-3 space-y-2.5">
                        @foreach ($meta as [$label, $value])
                            <div>
                                <dt class="text-[11px] text-[#606060]">{{ $label }}</dt>
                                <dd class="break-words text-[12px] font-medium text-[#0f0f0f]">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($publisher->note)
                        <div class="mt-3 rounded-lg bg-[#fafafa] p-3">
                            <p class="text-[11px] text-[#606060]">Catatan</p>
                            <p class="mt-1 whitespace-pre-line text-[12px] text-[#0f0f0f]">{{ $publisher->note }}</p>
                        </div>
                    @endif
                </div>

                <div class="overflow-hidden rounded-xl border border-[#e5e5e5] bg-white lg:col-span-2">
                    <div class="flex items-center justify-between gap-3 border-b border-[#e5e5e5] px-4 py-3">
                        <div>
                            <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Buku Penerbit Ini</h3>
                            <p class="text-[11px] text-[#606060]">Daftar judul yang menggunakan penerbit ini.</p>
                        </div>
                        <a href="{{ route('books.create') }}" class="rounded-lg border border-[#d3d3d3] px-2.5 py-1.5 text-[11px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Tambah Buku</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="px-4 py-2.5 text-[11px] font-medium">Judul</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Kategori</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Tahun</th>
                                    <th class="whitespace-nowrap px-4 py-2.5 text-[11px] font-medium">Eksemplar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @forelse ($publisher->books as $book)
                                    <tr class="align-top hover:bg-[#fafafa]">
                                        <td class="max-w-[280px] px-4 py-2.5">
                                            <a href="{{ route('books.show', $book) }}" class="block truncate font-medium text-[#0f0f0f] hover:text-[#C9402F]" title="{{ $book->title }}">{{ $book->title }}</a>
                                            <div class="truncate text-[11px] text-[#909090]">{{ $book->isbn ?: 'Tanpa ISBN' }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#606060]">{{ $book->category?->name ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $book->year ?: '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-[#0f0f0f]">{{ $book->copies_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-14 text-center">
                                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f2f2f2] text-[#909090]">
                                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            </div>
                                            <div class="text-[13px] font-medium text-[#0f0f0f]">Belum ada buku</div>
                                            <div class="mt-1 text-[12px] text-[#606060]">Hubungkan buku ke penerbit ini melalui form buku.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
