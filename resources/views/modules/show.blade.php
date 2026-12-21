<x-app-layout>
    <x-slot name="title">{{ $label }}</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$currentModule">
        <!-- Page header -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between mb-4">
            <div>
                <p class="text-[11px] text-[#606060] mb-1">Modul data</p>
                <h1 class="font-bold text-[18px] text-[#0f0f0f] leading-tight">{{ $label }}</h1>
                <p class="text-[12px] text-[#606060] mt-1">Model {{ $modelName }} • {{ $total }} data</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-[#d3d3d3] text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Dashboard
            </a>
        </div>

        <div class="max-w-7xl space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-white border border-[#e5e5e5] rounded-xl p-4">
                    <div class="text-[12px] text-[#606060]">Total data</div>
                    <div class="mt-1 text-[18px] font-bold text-[#0f0f0f]">{{ $total }}</div>
                </div>
                <div class="bg-white border border-[#e5e5e5] rounded-xl p-4">
                    <div class="text-[12px] text-[#606060]">Model</div>
                    <div class="mt-1 text-[12px] font-semibold text-[#0f0f0f] font-mono break-all">{{ $modelName }}</div>
                </div>
                <div class="bg-white border border-[#e5e5e5] rounded-xl p-4">
                    <div class="text-[12px] text-[#606060]">Tampilan</div>
                    <div class="mt-1 text-[12px] font-semibold text-[#0f0f0f]">20 data terbaru</div>
                </div>
            </div>

            <div class="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-[#e5e5e5] flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Daftar {{ $label }}</h3>
                        <p class="text-[12px] text-[#606060]">Data diambil dari model {{ $modelName }}.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md bg-[#f2f2f2] text-[10px] font-medium text-[#606060]">Read-only</span>
                </div>
                <div class="overflow-x-auto">
                    @if ($rows->isEmpty())
                        <div class="px-5 py-12 text-center">
                            <div class="w-14 h-14 mx-auto rounded-full bg-[#f2f2f2] flex items-center justify-center text-[#909090] mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            </div>
                            <div class="text-[12px] font-medium text-[#0f0f0f]">Belum ada data</div>
                            <div class="text-[12px] text-[#606060] mt-1">Data {{ strtolower($label) }} akan muncul di sini.</div>
                        </div>
                    @else
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    @foreach ($columns as $col)
                                        <th class="px-4 py-2.5 text-[11px] font-medium whitespace-nowrap">{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                @foreach ($rows as $row)
                                    <tr class="hover:bg-[#fafafa] align-top">
                                        @foreach ($columns as $col)
                                            @php($value = data_get($row, $col))
                                            <td class="px-4 py-2.5 text-[#0f0f0f] whitespace-nowrap">
                                                @if (is_bool($value))
                                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] {{ $value ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $value ? 'Ya' : 'Tidak' }}</span>
                                                @elseif ($value instanceof \BackedEnum)
                                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] bg-[#f2f2f2] text-[#444]">{{ $value->value }}</span>
                                                @elseif (is_array($value))
                                                    {{ json_encode($value, JSON_UNESCAPED_UNICODE) }}
                                                @elseif (is_null($value) || $value === '')
                                                    <span class="text-[#aaa]">-</span>
                                                @else
                                                    {{ \Illuminate\Support\Str::limit((string) $value, 60) }}
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
