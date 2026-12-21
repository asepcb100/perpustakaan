        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-[11px] text-[#606060]">Sirkulasi</p>
                <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">{{ $visit->exists ? 'Edit Kunjungan' : 'Form Kunjungan' }}</h1>
                <p class="mt-1 text-[12px] text-[#606060]">Catat kunjungan anggota, tamu, atau rombongan.</p>
            </div>
            <a href="{{ route('visits.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#d3d3d3] px-3 py-1.5 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="w-full rounded-xl border border-[#e5e5e5] bg-white p-4 sm:p-5">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-3 text-[12px] text-[#c0392b]">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $visit->exists ? route('visits.update', $visit) : route('visits.store') }}" class="space-y-4" x-data="{ type: @js(old('visitor_type', $visit->visitor_type ?? 'anggota')) }">
                @csrf
                @if($visit->exists) @method('PUT') @endif

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="visitor_type">Tipe Pengunjung <span class="text-[#c0392b]">*</span></label>
                        <select id="visitor_type" name="visitor_type" x-model="type" required class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            <option value="anggota">Anggota</option>
                            <option value="tamu">Tamu</option>
                            <option value="rombongan">Rombongan</option>
                        </select>
                        @error('visitor_type')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="visited_at">Waktu Kunjungan <span class="text-[#c0392b]">*</span></label>
                        <input id="visited_at" type="datetime-local" name="visited_at" value="{{ old('visited_at', optional($visit->visited_at)->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        @error('visited_at')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div x-show="type === 'anggota'">
                    <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="member_id">Anggota</label>
                    <select id="member_id" name="member_id" class="js-select2 w-full" data-placeholder="-- Pilih anggota --">
                        <option value=""></option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" @selected(old('member_id', $visit->member_id) == $member->id)>{{ $member->name }}{{ $member->member_no ? ' ('.$member->member_no.')' : '' }}{{ $member->class_name ? ' - '.$member->class_name : '' }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-[#909090]">Ketik nama/nomor anggota untuk mencari.</p>
                    @error('member_id')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="visitor_name">Nama Pengunjung <span x-show="type !== 'anggota'" class="text-[#c0392b]">*</span></label>
                        <input id="visitor_name" type="text" name="visitor_name" value="{{ old('visitor_name', $visit->visitor_name) }}" placeholder="Isi jika tamu/rombongan atau nama manual" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        @error('visitor_name')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="class_name">Kelas / Rombel</label>
                        <input id="class_name" type="text" name="class_name" value="{{ old('class_name', $visit->class_name) }}" placeholder="Contoh: VII A" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        @error('class_name')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="purpose">Tujuan</label>
                        <input id="purpose" type="text" name="purpose" value="{{ old('purpose', $visit->purpose) }}" placeholder="Baca, pinjam, mengembalikan, dll." class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                        @error('purpose')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="method">Metode <span class="text-[#c0392b]">*</span></label>
                        <select id="method" name="method" required class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            @foreach($methods as $method)
                                <option value="{{ $method->value }}" @selected(old('method', $visit->method?->value ?? 'manual') === $method->value)>{{ $method->label() }}</option>
                            @endforeach
                        </select>
                        @error('method')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-[11px] font-medium text-[#606060]" for="notes">Catatan</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Catatan tambahan (opsional)" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">{{ old('notes', $visit->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#efefef] pt-4">
                    <a href="{{ route('visits.index') }}" class="rounded-full border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Batal</a>
                    <button type="submit" class="rounded-full bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">{{ $visit->exists ? 'Simpan Perubahan' : 'Simpan Kunjungan' }}</button>
                </div>
            </form>
        </div>

        @push('styles')
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <style>
                .select2-container { width: 100% !important; }
                .select2-container .select2-selection--single { height: 38px; border: 1px solid #d8d8d8; border-radius: 0.5rem; background: #fff; }
                .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; padding-left: 12px; padding-right: 28px; font-size: 12px; color: #0f0f0f; }
                .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #9a9a9a; }
                .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
                .select2-dropdown { border-color: #d8d8d8; border-radius: 0.5rem; font-size: 12px; }
                .select2-container--default .select2-search--dropdown .select2-search__field { border: 1px solid #d8d8d8; border-radius: 0.375rem; font-size: 12px; padding: 6px 8px; }
                .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #C9402F; }
                .select2-container--default.select2-container--focus .select2-selection--single { border-color: #E8604F; box-shadow: 0 0 0 1px #E8604F; outline: none; }
            </style>
        @endpush
        @push('scripts')
            <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const $member = $('#member_id');
                    $member.select2({ width: '100%', placeholder: $member.data('placeholder'), allowClear: true });
                });
            </script>
        @endpush
