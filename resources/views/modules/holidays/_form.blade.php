@php
    $holiday = $holiday ?? new \App\Models\Holiday();
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[11px] font-medium text-[#606060] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isRecurring = (bool) old('is_recurring', $holiday->is_recurring ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4"
      x-data="{ recurring: {{ $isRecurring ? 'true' : 'false' }} }">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-swal-errors />

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Hari Libur</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Tanggal dan nama hari libur.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="date">Tanggal <span class="text-[#c0392b]">*</span></label>
                <input id="date" name="date" type="date" value="{{ old('date', $holiday->date?->format('Y-m-d')) }}" class="{{ $inputClass }}" required>
                @error('date')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="name">Nama <span class="text-[#c0392b]">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $holiday->name) }}" class="{{ $inputClass }}" placeholder="Contoh: Hari Natal" required>
                @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Berulang Tiap Tahun</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Apakah hari libur ini berulang setiap tahun?</p>
        <div class="flex h-[38px] items-center gap-3">
            <input type="hidden" name="is_recurring" :value="recurring ? 1 : 0">
            <button type="button" @click="recurring = !recurring" role="switch" :aria-checked="recurring"
                class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-offset-1"
                :class="recurring ? 'bg-[#23866F] focus:ring-[#23866F]' : 'bg-[#d3d3d3] focus:ring-[#909090]'">
                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform"
                    :class="recurring ? 'translate-x-6' : 'translate-x-1'"></span>
            </button>
            <span class="text-[12px] font-medium" :class="recurring ? 'text-[#1e7a3d]' : 'text-[#606060]'" x-text="recurring ? 'Ya, berulang tiap tahun' : 'Tidak berulang'"></span>
        </div>
        @error('is_recurring')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('holidays.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $submitLabel ?? 'Simpan' }}
        </button>
    </div>
</form>
