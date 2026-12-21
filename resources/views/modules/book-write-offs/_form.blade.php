@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $writeOff->exists;
    $selectedStatus = old('status', $writeOff->status?->value ?? 'draft');
@endphp
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
    .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
    .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<form method="POST" action="{{ $action }}" x-data="{ status: {{ \Illuminate\Support\Js::from($selectedStatus) }}, init() {
    const self = this;
    ['proposed_by','approved_by','status'].forEach((id) => {
        const $el = window.jQuery(this.$refs[id]);
        $el.select2({ width: '100%', placeholder: 'Pilih...', allowClear: id !== 'proposed_by' && id !== 'status' });
        $el.on('change', function() { if (id === 'status') self.status = this.value; });
    });
}}" class="space-y-4">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Dokumen</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Informasi utama dokumen penghapusan koleksi.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="document_number">Nomor Dokumen</label>
                <input id="document_number" type="text" value="{{ old('document_number', $writeOff->document_number) }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] font-mono text-[#606060]" readonly tabindex="-1">
                <p class="mt-1 text-[10px] text-[#909090]">Dibuat otomatis oleh sistem.</p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="status">Status <span class="text-[#c0392b]">*</span></label>
                <select id="status" name="status" x-ref="status" class="w-full" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="proposed_at">Tanggal Pengajuan <span class="text-[#c0392b]">*</span></label>
                <input id="proposed_at" name="proposed_at" type="date" value="{{ old('proposed_at', $writeOff->proposed_at?->format('Y-m-d') ?? now()->toDateString()) }}" class="{{ $inputClass }}" required>
                @error('proposed_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="proposed_by">Pengusul <span class="text-[#c0392b]">*</span></label>
                <select id="proposed_by" name="proposed_by" x-ref="proposed_by" class="w-full" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('proposed_by', $writeOff->proposed_by) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('proposed_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-show="status === 'disetujui'" x-cloak>
                <label class="{{ $labelClass }}" for="approved_at">Tanggal Persetujuan</label>
                <input id="approved_at" name="approved_at" type="date" value="{{ old('approved_at', $writeOff->approved_at?->format('Y-m-d')) }}" class="{{ $inputClass }}">
                @error('approved_at')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-show="status === 'disetujui'" x-cloak>
                <label class="{{ $labelClass }}" for="approved_by">Penyetuju</label>
                <select id="approved_by" name="approved_by" x-ref="approved_by" class="w-full">
                    <option value=""></option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('approved_by', $writeOff->approved_by) === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('approved_by')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Alasan & Nilai</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Ringkasan alasan penghapusan dan estimasi nilai aset.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="reason">Alasan</label>
                <input id="reason" name="reason" type="text" value="{{ old('reason', $writeOff->reason) }}" class="{{ $inputClass }}" placeholder="Rusak berat / hilang / usang">
                @error('reason')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="total_value">Total Nilai (Rp)</label>
                <input id="total_value" name="total_value" type="number" step="0.01" min="0" value="{{ old('total_value', $writeOff->total_value ?? 0) }}" class="{{ $inputClass }}" placeholder="0">
                <p class="mt-1 text-[10px] text-[#909090]">Akan diperbarui otomatis saat item ditambah/diubah.</p>
                @error('total_value')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="note">Catatan</label>
                <textarea id="note" name="note" rows="3" class="{{ $inputClass }}" placeholder="Catatan tambahan...">{{ old('note', $writeOff->note) }}</textarea>
                @error('note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('book-write-offs.show', $writeOff) : route('book-write-offs.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}
        </button>
    </div>
</form>
