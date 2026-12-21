@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $loan->exists;
@endphp
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
    .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
    .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
    .select2-search--dropdown .select2-search__field { border: 1px solid #d8d8d8; border-radius: 0.375rem; font-size: 12px; padding: 6px 8px; }
    .select2-search--dropdown .select2-search__field:focus { border-color: #E8604F; outline: none; box-shadow: 0 0 0 1px #E8604F; }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #C9402F; }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<form method="POST" action="{{ $action }}" class="space-y-4"
      x-data="{
          initSelects() {
              if (typeof window.jQuery === 'undefined' || !window.jQuery.fn || !window.jQuery.fn.select2) {
                  setTimeout(() => this.initSelects(), 80);
                  return;
              }
              const $ = window.jQuery;
              if (this.$refs.memberSelect && !$(this.$refs.memberSelect).hasClass('select2-hidden-accessible')) {
                  $(this.$refs.memberSelect).select2({ width: '100%', placeholder: 'Cari nama atau nomor anggota...', allowClear: true });
              }
              if (this.$refs.userSelect && !$(this.$refs.userSelect).hasClass('select2-hidden-accessible')) {
                  $(this.$refs.userSelect).select2({ width: '100%', placeholder: 'Pilih petugas' });
              }
          }
      }"
      x-init="initSelects()">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @if ($errors->any())
        <div class="rounded-xl border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3">
            <p class="text-[12px] font-semibold text-[#c0392b]">Ada {{ $errors->count() }} kesalahan pada form.</p>
            <ul class="mt-1 list-disc pl-4 text-[11px] text-[#a5342a]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Data Peminjaman</h3>
        <p class="mb-3 text-[11px] text-[#606060]">
            {{ $isEdit ? 'Perbarui informasi transaksi peminjaman.' : 'Langkah 1: Isi data anggota & transaksi, lalu pilih buku pada halaman detail.' }}
        </p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="loan_no">Nomor Peminjaman</label>
                <input id="loan_no" type="text" value="{{ old('loan_no', $loan->loan_no) }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] font-mono text-[#606060]" readonly tabindex="-1">
                <p class="mt-1 text-[10px] text-[#909090]">Dibuat otomatis oleh sistem.</p>
            </div>
            <div>
                <label class="{{ $labelClass }}" for="loan_date">Tanggal Pinjam <span class="text-[#c0392b]">*</span></label>
                <input id="loan_date" name="loan_date" type="date" value="{{ old('loan_date', $loan->loan_date?->format('Y-m-d')) }}" class="{{ $inputClass }}" required>
                @error('loan_date')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="member_id">Anggota <span class="text-[#c0392b]">*</span></label>
                <select id="member_id" x-ref="memberSelect" name="member_id" class="{{ $inputClass }}" required>
                    <option value=""></option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected(old('member_id', $loan->member_id) === $member->id)>{{ $member->name }}{{ $member->member_no ? ' — '.$member->member_no : '' }}</option>
                    @endforeach
                </select>
                @error('member_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="loan_type">Jenis Pinjam <span class="text-[#c0392b]">*</span></label>
                <select id="loan_type" name="loan_type" class="{{ $inputClass }}" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('loan_type', $loan->loan_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('loan_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="user_id">Petugas @if ($isEdit)<span class="text-[#c0392b]">*</span>@endif</label>
                @if ($isEdit)
                    <select id="user_id" x-ref="userSelect" name="user_id" class="{{ $inputClass }}" required>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $loan->user_id) === $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                @else
                    <input type="text" value="{{ auth()->user()?->name ?: '-' }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] text-[#606060]" readonly tabindex="-1">
                    <p class="mt-1 text-[10px] text-[#909090]">Otomatis sesuai petugas yang login.</p>
                @endif
            </div>
            <div>
                <label class="{{ $labelClass }}" for="status">Status @if ($isEdit)<span class="text-[#c0392b]">*</span>@endif</label>
                @if ($isEdit)
                    <select id="status" name="status" class="{{ $inputClass }}" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $loan->status?->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                @else
                    <input type="text" value="{{ \App\Enums\LoanStatus::Dipinjam->label() }}" class="{{ $inputClass }} cursor-not-allowed bg-[#f7f7f7] text-[#606060]" readonly tabindex="-1">
                    <p class="mt-1 text-[10px] text-[#909090]">Status awal otomatis Dipinjam.</p>
                @endif
            </div>
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="3" class="{{ $inputClass }}" placeholder="Catatan peminjaman...">{{ old('notes', $loan->notes) }}</textarea>
                @error('notes')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>
    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('loans.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Pilih Buku' }}</button>
    </div>
</form>
