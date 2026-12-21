@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $procurementRequest->exists;
    $selectedStatus = old('status', $procurementRequest->status?->value ?? 'draft');
@endphp

<form method="POST" action="{{ $action }}" x-data="{ status: @js($selectedStatus) }" class="space-y-4">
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Permintaan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Nomor, judul, dan target pengadaan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="number">Nomor Permintaan</label>
                <input id="number" name="number" type="text" value="{{ old('number', $procurementRequest->number) }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] font-mono text-[#606060]" readonly tabindex="-1">
                <p class="mt-1 text-[10px] text-[#909090]">Dibuat otomatis oleh sistem.</p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="needed_by">Dibutuhkan Pada</label>
                <input id="needed_by" name="needed_by" type="date" value="{{ old('needed_by', $procurementRequest->needed_by?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('needed_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="title">Judul Permintaan <span class="text-[#c0392b]">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $procurementRequest->title) }}" class="{{ $inputClass }}" placeholder="Contoh: Pengadaan buku pelajaran semester ganjil" required autofocus>
                @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="target_group">Target Pengguna</label>
                <input id="target_group" name="target_group" type="text" value="{{ old('target_group', $procurementRequest->target_group) }}" class="{{ $inputClass }}" placeholder="Contoh: Siswa kelas X, Guru mapel IPA">
                @error('target_group')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Pemohon &amp; Status</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Pihak pengusul dan posisi persetujuan permintaan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="requested_by">Pemohon <span class="text-[#c0392b]">*</span></label>
                <select id="requested_by" name="requested_by" class="{{ $inputClass }}" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('requested_by', $procurementRequest->requested_by) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('requested_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="status">Status <span class="text-[#c0392b]">*</span></label>
                <select id="status" name="status" x-model="status" class="{{ $inputClass }}" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                @if ($procurementRequest->approved_at)
                    <p class="mt-1 text-[11px] text-[#23866F]">
                        Disetujui{{ $procurementRequest->approver?->name ? ' oleh '.$procurementRequest->approver->name : '' }} pada {{ $procurementRequest->approved_at->translatedFormat('d M Y H.i') }}.
                    </p>
                @endif
            </div>
            <div x-show="['ditolak', 'dibatalkan', 'ditutup'].includes(status)" x-cloak class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="closed_reason">Alasan Penolakan/Penutupan</label>
                <input id="closed_reason" name="closed_reason" type="text" value="{{ old('closed_reason', $procurementRequest->closed_reason) }}" class="{{ $inputClass }}" placeholder="Contoh: Anggaran tidak tersedia">
                @error('closed_reason')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="4" class="{{ $inputClass }}" placeholder="Catatan tambahan untuk permintaan ini...">{{ old('note', $procurementRequest->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('procurement-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Permintaan' }}
        </button>
    </div>
</form>
