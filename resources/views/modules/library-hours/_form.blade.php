@php
    $hour = $libraryHour ?? new \App\Models\LibraryHour();
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white py-2 px-3 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[11px] font-medium text-[#606060] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $openTime = old('open_time', $hour->open_time ? substr($hour->open_time, 0, 5) : '');
    $closeTime = old('close_time', $hour->close_time ? substr($hour->close_time, 0, 5) : '');
    [$openHour, $openMinute] = $openTime ? explode(':', $openTime) : ['', ''];
    [$closeHour, $closeMinute] = $closeTime ? explode(':', $closeTime) : ['', ''];
    $isClosed = (bool) old('is_closed', $hour->is_closed);
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4"
      x-data="{
          closed: {{ $isClosed ? 'true' : 'false' }},
          openHour: @js($openHour),
          openMinute: @js($openMinute),
          closeHour: @js($closeHour),
          closeMinute: @js($closeMinute),
          get open() {
              return this.openHour !== '' && this.openMinute !== '' ? this.openHour + ':' + this.openMinute : '';
          },
          get close() {
              return this.closeHour !== '' && this.closeMinute !== '' ? this.closeHour + ':' + this.closeMinute : '';
          },
          get minutes() {
              if (!this.open || !this.close) return null;
              const [oh, om] = this.open.split(':').map(Number);
              const [ch, cm] = this.close.split(':').map(Number);
              if ([oh, om, ch, cm].some(Number.isNaN)) return null;
              let diff = (ch * 60 + cm) - (oh * 60 + om);
              if (diff < 0) diff += 24 * 60;
              return diff;
          },
          get durationLabel() {
              const total = this.minutes;
              if (total === null) return '';
              const hours = Math.floor(total / 60);
              const mins = total % 60;
              const parts = [];
              if (hours > 0) parts.push(hours + ' jam');
              if (mins > 0) parts.push(mins + ' menit');
              return parts.length ? parts.join(' ') : '0 menit';
          }
      }">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-swal-errors />

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Jam Operasional</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Hari dan status buka/tutup perpustakaan.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="day_of_week">Hari <span class="text-[#c0392b]">*</span></label>
                <select id="day_of_week" name="day_of_week" class="{{ $inputClass }}" required>
                    <option value="">-- Pilih --</option>
                    @foreach (['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $value => $dayName)
                        <option value="{{ $value }}" {{ (string) old('day_of_week', $hour->day_of_week) === (string) $value ? 'selected' : '' }}>{{ $dayName }}</option>
                    @endforeach
                </select>
                @error('day_of_week')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}">Status</label>
                <div class="flex h-[38px] items-center gap-3">
                    <input type="hidden" name="is_closed" :value="closed ? 1 : 0">
                    <button type="button" @click="closed = !closed" role="switch" :aria-checked="closed"
                        class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-offset-1"
                        :class="closed ? 'bg-[#C9402F] focus:ring-[#C9402F]' : 'bg-[#23866F] focus:ring-[#23866F]'">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform"
                            :class="closed ? 'translate-x-6' : 'translate-x-1'"></span>
                    </button>
                    <span class="text-[12px] font-medium" :class="closed ? 'text-[#c0392b]' : 'text-[#1e7a3d]'" x-text="closed ? 'Tutup' : 'Buka'"></span>
                </div>
                @error('is_closed')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Jam Operasional</h3>
                <p class="mb-3 text-[11px] text-[#606060]">Pilih jam dan menit (format Indonesia, 24 jam).</p>
            </div>
            <span x-show="minutes !== null" x-cloak class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-[#e9f7ee] px-2.5 py-1 text-[11px] font-medium text-[#1e7a3d]">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Aktif <span class="font-semibold" x-text="durationLabel"></span>
            </span>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}">Jam Buka <span class="text-[#c0392b]">*</span></label>
                <input type="hidden" name="open_time" :value="open">
                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-1.5">
                    <select x-model="openHour" class="{{ $inputClass }}" aria-label="Jam buka" required>
                        <option value="">Jam</option>
                        @for ($h = 0; $h < 24; $h++)
                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                        @endfor
                    </select>
                    <span class="text-[12px] font-semibold text-[#606060]">:</span>
                    <select x-model="openMinute" class="{{ $inputClass }}" aria-label="Menit buka" required>
                        <option value="">Menit</option>
                        @for ($m = 0; $m < 60; $m++)
                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                        @endfor
                    </select>
                </div>
                <p class="mt-1 text-[11px] text-[#909090]">Contoh: 08 : 00</p>
                @error('open_time')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}">Jam Tutup <span class="text-[#c0392b]">*</span></label>
                <input type="hidden" name="close_time" :value="close">
                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-1.5">
                    <select x-model="closeHour" class="{{ $inputClass }}" aria-label="Jam tutup" required>
                        <option value="">Jam</option>
                        @for ($h = 0; $h < 24; $h++)
                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                        @endfor
                    </select>
                    <span class="text-[12px] font-semibold text-[#606060]">:</span>
                    <select x-model="closeMinute" class="{{ $inputClass }}" aria-label="Menit tutup" required>
                        <option value="">Menit</option>
                        @for ($m = 0; $m < 60; $m++)
                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                        @endfor
                    </select>
                </div>
                <p class="mt-1 text-[11px] text-[#909090]">Contoh: 15 : 00</p>
                @error('close_time')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
        <p x-show="minutes !== null" x-cloak class="mt-3 text-[11px] text-[#606060]">
            Durasi buka: <span class="font-medium text-[#0f0f0f]" x-text="durationLabel"></span>
            <span x-show="closed" x-cloak>(status: tutup)</span>
        </p>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('library-hours.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $submitLabel ?? 'Simpan' }}
        </button>
    </div>
</form>
