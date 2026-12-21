@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $receipt->exists;
    $selectedSource = old('source', $receipt->source ?? 'pembelian');
@endphp

<form method="POST" action="{{ $action }}" x-data="{ source: @js($selectedSource) }" class="space-y-4">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Penerimaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nomor dokumen dan tanggal buku diterima.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="receipt_number">Nomor Penerimaan</label>
                <input id="receipt_number" name="receipt_number" type="text" value="{{ old('receipt_number', $receipt->receipt_number) }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] font-mono text-[#606060]" readonly tabindex="-1">
                <p class="mt-1 text-[10px] text-[#909090]">Dibuat otomatis oleh sistem.</p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="received_at">Tanggal Terima <span class="text-[#c0392b]">*</span></label>
                <input id="received_at" name="received_at" type="date" value="{{ old('received_at', $receipt->received_at?->format('Y-m-d') ?? now()->toDateString()) }}" class="{{ $inputClass }}" required autofocus>
                @error('received_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="source">Sumber Perolehan <span class="text-[#c0392b]">*</span></label>
                <select id="source" name="source" x-model="source" class="{{ $inputClass }}" required>
                    @foreach ($sources as $source)
                        <option value="{{ $source }}" @selected($selectedSource === $source)>{{ ucfirst($source) }}</option>
                    @endforeach
                </select>
                @error('source')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="received_by">Penerima <span class="text-[#c0392b]">*</span></label>
                <select id="received_by" name="received_by" class="{{ $inputClass }}" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('received_by', $receipt->received_by) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('received_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Asal Perolehan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Data pemasok, donatur, dan sumber dana.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div x-show="['pembelian', 'transfer', 'tukar', 'lainnya'].includes(source)" x-cloak>
                <label class="{{ $labelClass }}" for="supplier">Pemasok</label>
                <input id="supplier" name="supplier" type="text" value="{{ old('supplier', $receipt->supplier) }}" class="{{ $inputClass }}" placeholder="Nama toko/penerbit">
                @error('supplier')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-show="['pembelian', 'transfer', 'tukar', 'lainnya'].includes(source)" x-cloak>
                <label class="{{ $labelClass }}" for="invoice_no">Nomor Invoice</label>
                <input id="invoice_no" name="invoice_no" type="text" value="{{ old('invoice_no', $receipt->invoice_no) }}" class="{{ $inputClass }}" placeholder="INV/2026/...">
                @error('invoice_no')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-show="['pembelian', 'transfer', 'tukar', 'lainnya'].includes(source)" x-cloak>
                <label class="{{ $labelClass }}" for="purchased_at">Tanggal Pembelian</label>
                <input id="purchased_at" name="purchased_at" type="date" value="{{ old('purchased_at', $receipt->purchased_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('purchased_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-show="['hibah', 'donasi'].includes(source)" x-cloak>
                <label class="{{ $labelClass }}" for="donor_name">Nama Donatur</label>
                <input id="donor_name" name="donor_name" type="text" value="{{ old('donor_name', $receipt->donor_name) }}" class="{{ $inputClass }}" placeholder="Perorangan/lembaga">
                @error('donor_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <label class="{{ $labelClass }} mb-0">Sumber Dana</label>
                    <a href="{{ route('funding-sources.index') }}" class="text-[11px] font-medium text-[#C9402F] hover:underline">Kelola sumber dana</a>
                </div>
                <p class="mb-2 text-[10px] text-[#909090]">Pilih satu sumber dana (opsional).</p>
                <div class="overflow-hidden rounded-lg border border-[#e5e5e5]">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-[12px]">
                            <thead class="bg-[#fafafa]">
                                <tr class="border-b border-[#e5e5e5] text-left text-[#606060]">
                                    <th class="w-10 px-3 py-2 text-[11px] font-medium">Pilih</th>
                                    <th class="px-3 py-2 text-[11px] font-medium">Kode</th>
                                    <th class="px-3 py-2 text-[11px] font-medium">Nama Sumber Dana</th>
                                    <th class="px-3 py-2 text-[11px] font-medium">Tahun</th>
                                    <th class="px-3 py-2 text-[11px] font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#efefef]">
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-3 py-2">
                                        <input type="radio" name="funding_source_id" value="" class="h-4 w-4 border-[#d8d8d8] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('funding_source_id', $receipt->funding_source_id) === null || old('funding_source_id', $receipt->funding_source_id) === '')>
                                    </td>
                                    <td class="px-3 py-2 text-[#909090]" colspan="4">Tanpa sumber dana</td>
                                </tr>
                                @forelse ($fundingSources as $fundingSource)
                                    <tr class="hover:bg-[#fafafa]">
                                        <td class="px-3 py-2">
                                            <input type="radio" name="funding_source_id" value="{{ $fundingSource->id }}" class="h-4 w-4 border-[#d8d8d8] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('funding_source_id', $receipt->funding_source_id) === $fundingSource->id)>
                                        </td>
                                        <td class="px-3 py-2">
                                            <span class="inline-flex rounded-md bg-[#f2f2f2] px-2 py-0.5 font-mono text-[10px] font-medium text-[#606060]">{{ $fundingSource->code ?: '-' }}</span>
                                        </td>
                                        <td class="px-3 py-2 font-medium text-[#0f0f0f]">{{ $fundingSource->name }}</td>
                                        <td class="px-3 py-2 text-[#606060]">{{ $fundingSource->fiscal_year ?: '-' }}</td>
                                        <td class="px-3 py-2">
                                            <span class="rounded-md px-2 py-0.5 text-[10px] font-medium {{ $fundingSource->is_active ? 'bg-[#E7F5F0] text-[#23866F]' : 'bg-gray-100 text-gray-600' }}">{{ $fundingSource->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-6 text-center text-[12px] text-[#606060]">
                                            Belum ada sumber dana. <a href="{{ route('funding-sources.create') }}" class="font-medium text-[#C9402F] hover:underline">Tambah sekarang</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @error('funding_source_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="3" class="{{ $inputClass }}" placeholder="Catatan tambahan penerimaan...">{{ old('note', $receipt->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('book-receipts.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Penerimaan' }}
        </button>
    </div>
</form>
