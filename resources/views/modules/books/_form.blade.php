@php
    $inputClass = 'w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]';
    $labelClass = 'block text-[12px] font-medium text-[#0f0f0f] mb-1';
    $errorClass = 'mt-1 text-[11px] text-[#c0392b]';
    $isEdit = $book->exists;
    $publisherOptions = $publishers->map(fn ($publisher) => [
        'id' => $publisher->id,
        'name' => $publisher->name,
        'city' => $publisher->city,
    ])->values()->all();
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" x-data="{
    publishers: @js($publisherOptions),
    publisherId: @js((string) old('publisher_id', $book->publisher_id ?? '')),
    publisherOpen: false,
    publisherQuery: '',
    publisherModal: false,
    quick: { name: '', city: '', phone: '', email: '' },
    quickErrors: {},
    quickError: '',
    quickSaved: '',
    saving: false,
    csrf: @js(csrf_token()),
    get selectedPublisher() {
        return this.publishers.find((publisher) => publisher.id === this.publisherId) || null;
    },
    get selectedPublisherLabel() {
        return this.selectedPublisher ? this.selectedPublisher.name : 'Tanpa penerbit';
    },
    get filteredPublishers() {
        const query = this.publisherQuery.trim().toLowerCase();
        if (!query) return this.publishers;
        return this.publishers.filter((publisher) => (publisher.name + ' ' + (publisher.city || '')).toLowerCase().includes(query));
    },
    pickPublisher(id) {
        this.publisherId = id;
        this.publisherOpen = false;
        this.publisherQuery = '';
    },
    openPublisherModal() {
        this.quick = { name: '', city: '', phone: '', email: '' };
        this.quickErrors = {};
        this.quickError = '';
        this.publisherModal = true;
        this.$nextTick(() => this.$refs.quickName?.focus());
    },
    closePublisherModal() {
        this.publisherModal = false;
    },
    async savePublisher() {
        if (this.saving) return;
        this.saving = true;
        this.quickErrors = {};
        this.quickError = '';
        try {
            const response = await fetch(@js(route('publishers.quick-store', [], false)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrf,
                },
                body: JSON.stringify(this.quick),
            });
            const data = await response.json().catch(() => ({}));
            if (response.status === 422) {
                this.quickErrors = Object.fromEntries(Object.entries(data.errors || {}).map(([key, value]) => [key, value[0]]));
                return;
            }
            if (!response.ok) {
                throw new Error(data.message || 'Gagal menyimpan penerbit.');
            }
            this.publishers.push(data.publisher);
            this.pickPublisher(data.publisher.id);
            this.publisherModal = false;
            this.quickSaved = 'Penerbit ' + data.publisher.name + ' berhasil ditambahkan.';
        } catch (error) {
            this.quickError = error.message || 'Gagal menyimpan penerbit.';
        } finally {
            this.saving = false;
        }
    }
}" class="space-y-4">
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
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Identitas Buku</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Judul dan data penerbitan utama.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}" for="title">Judul <span class="text-[#c0392b]">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" class="{{ $inputClass }}" placeholder="Judul lengkap buku" required autofocus>
                @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="author">Penulis</label>
                <input id="author" name="author" type="text" value="{{ old('author', $book->author) }}" class="{{ $inputClass }}" placeholder="Nama penulis">
                @error('author')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="publisher_id">Penerbit</label>
                <div class="flex items-start gap-2">
                    <div class="relative flex-1" @click.outside="publisherOpen = false">
                        <input id="publisher_id" name="publisher_id" type="hidden" :value="publisherId">
                        <button type="button" @click="publisherOpen = !publisherOpen" :aria-expanded="publisherOpen" class="{{ $inputClass }} flex items-center justify-between gap-2 text-left">
                            <span class="truncate" :class="publisherId ? 'text-[#0f0f0f]' : 'text-[#9a9a9a]'" x-text="selectedPublisherLabel"></span>
                            <svg class="h-4 w-4 shrink-0 text-[#909090]" :class="publisherOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div x-show="publisherOpen" x-cloak class="absolute z-30 mt-1 w-full overflow-hidden rounded-lg border border-[#d8d8d8] bg-white shadow-lg">
                            <div class="border-b border-[#efefef] p-2">
                                <input type="text" x-model="publisherQuery" placeholder="Cari penerbit..." class="w-full rounded-md border border-[#d8d8d8] bg-white px-2.5 py-1.5 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                            </div>
                            <ul class="max-h-56 overflow-y-auto py-1 text-[12px]">
                                <li>
                                    <button type="button" @click="pickPublisher('')" class="flex w-full items-center px-3 py-1.5 text-left hover:bg-[#f7f7f7]" :class="publisherId === '' ? 'bg-[#fdf2f1] font-medium text-[#C9402F]' : 'text-[#0f0f0f]'">Tanpa penerbit</button>
                                </li>
                                <template x-for="publisher in filteredPublishers" :key="publisher.id">
                                    <li>
                                        <button type="button" @click="pickPublisher(publisher.id)" class="flex w-full items-center justify-between gap-2 px-3 py-1.5 text-left hover:bg-[#f7f7f7]" :class="publisherId === publisher.id ? 'bg-[#fdf2f1] font-medium text-[#C9402F]' : 'text-[#0f0f0f]'">
                                            <span class="truncate" x-text="publisher.name"></span>
                                            <span class="shrink-0 text-[10px] text-[#909090]" x-text="publisher.city || ''"></span>
                                        </button>
                                    </li>
                                </template>
                                <li x-show="filteredPublishers.length === 0">
                                    <p class="px-3 py-2 text-[11px] text-[#909090]">Penerbit tidak ditemukan. Gunakan tombol + untuk menambah.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <button type="button" @click="openPublisherModal()" title="Tambah penerbit cepat" class="inline-flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-lg border border-[#d3d3d3] bg-white text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                    </button>
                </div>
                <p class="mt-1 text-[10px] text-[#909090]">Ketik untuk mencari penerbit atau klik tombol + untuk menambah cepat.</p>
                <p x-show="quickSaved" x-cloak class="mt-1 text-[10px] font-medium text-[#1f7a4d]" x-text="quickSaved"></p>
                @error('publisher_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="place_of_publication">Kota Terbit</label>
                <input id="place_of_publication" name="place_of_publication" type="text" value="{{ old('place_of_publication', $book->place_of_publication) }}" class="{{ $inputClass }}" placeholder="Contoh: Jakarta">
                @error('place_of_publication')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="edition">Edisi</label>
                <input id="edition" name="edition" type="text" value="{{ old('edition', $book->edition) }}" class="{{ $inputClass }}" placeholder="Contoh: Edisi 2">
                @error('edition')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="year">Tahun Terbit</label>
                <input id="year" name="year" type="number" min="1000" max="2100" value="{{ old('year', $book->year) }}" class="{{ $inputClass }}" placeholder="{{ date('Y') }}">
                @error('year')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="isbn">ISBN</label>
                <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn) }}" class="{{ $inputClass }}" placeholder="978-...">
                @error('isbn')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Sampul Buku</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Unggah gambar sampul dengan rasio buku 2:3. Pratinjau tampil langsung setelah dipilih.</p>
        <div x-data="{
            preview: @js($book->cover_url),
            removed: @js((bool) old('remove_cover')),
            objectUrl: null,
            pick(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                this.removed = false;
                if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = URL.createObjectURL(file);
                this.preview = this.objectUrl;
            },
            clear() {
                if (this.objectUrl) {
                    URL.revokeObjectURL(this.objectUrl);
                    this.objectUrl = null;
                }
                this.preview = null;
                this.removed = true;
                if (this.$refs.cover) this.$refs.cover.value = '';
            }
        }" class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <input x-ref="cover" id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)">
            <input type="hidden" name="remove_cover" :value="removed ? '1' : '0'">
            <button type="button" @click="$refs.cover.click()" class="group relative aspect-[2/3] w-[132px] shrink-0 overflow-hidden rounded-xl border border-[#e5e5e5] bg-[#f2f2f2]" title="Pilih atau ganti sampul">
                <template x-if="preview">
                    <img :src="preview" alt="Pratinjau sampul" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview">
                    <span class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-[#fdf2f1] to-[#f2f2f2] text-[#C9402F]">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"/></svg>
                        <span class="px-2 text-center text-[10px] font-medium text-[#909090]">Pilih sampul</span>
                    </span>
                </template>
                <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-[11px] font-semibold text-white opacity-0 transition group-hover:opacity-100">Ganti</span>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[12px] font-medium text-[#0f0f0f]">Gambar Sampul</p>
                <p class="mt-0.5 text-[11px] text-[#606060]">JPG, PNG, atau WebP maksimal 4 MB. Disarankan rasio 2:3 agar tampil rapi seperti buku.</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="button" @click="$refs.cover.click()" class="inline-flex items-center gap-1.5 rounded-lg border border-[#d3d3d3] bg-white px-3 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V6m0 0L8.25 9.75M12 6l3.75 3.75M3.75 20.25h16.5"/></svg>
                        Pilih Gambar
                    </button>
                    <button type="button" x-show="preview" x-cloak @click="clear()" class="inline-flex items-center gap-1.5 rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-3 py-2 text-[12px] font-medium text-[#c0392b] hover:bg-[#fbe4e0]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        Hapus
                    </button>
                </div>
                <p x-show="removed" x-cloak class="mt-2 text-[11px] font-medium text-[#c0392b]">Sampul akan dihapus saat disimpan.</p>
                @error('cover')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Klasifikasi &amp; Penempatan</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Kategori, rak, dan kode klasifikasi koleksi.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="{{ $inputClass }}">
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="shelf_id">Rak</label>
                <select id="shelf_id" name="shelf_id" class="{{ $inputClass }}">
                    <option value="">Tanpa rak</option>
                    @foreach ($shelves as $shelf)
                        <option value="{{ $shelf->id }}" @selected(old('shelf_id', $book->shelf_id) === $shelf->id)>{{ $shelf->code }} — {{ $shelf->name }}</option>
                    @endforeach
                </select>
                @error('shelf_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="classification_code">Kode Klasifikasi</label>
                <input id="classification_code" name="classification_code" type="text" value="{{ old('classification_code', $book->classification_code) }}" class="{{ $inputClass }}" placeholder="Contoh: 500">
                @error('classification_code')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="subject">Subjek</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject', $book->subject) }}" class="{{ $inputClass }}" placeholder="Contoh: Sains">
                @error('subject')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="grade_level">Tingkat</label>
                <input id="grade_level" name="grade_level" type="text" value="{{ old('grade_level', $book->grade_level) }}" class="{{ $inputClass }}" placeholder="Contoh: SMA">
                @error('grade_level')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="language">Bahasa</label>
                <input id="language" name="language" type="text" value="{{ old('language', $book->language) }}" class="{{ $inputClass }}" placeholder="Contoh: Indonesia">
                @error('language')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-[12px] font-medium text-[#0f0f0f]">
                    <input type="checkbox" name="is_reference" value="1" class="h-4 w-4 rounded border-[#d8d8d8] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('is_reference', $book->is_reference))>
                    Buku referensi (hanya baca di tempat)
                </label>
                @error('is_reference')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Sumber &amp; Format</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Asal perolehan dan media koleksi.</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="{{ $labelClass }}" for="source">Sumber <span class="text-[#c0392b]">*</span></label>
                <select id="source" name="source" class="{{ $inputClass }}" required>
                    @foreach ($sources as $source)
                        <option value="{{ $source->value }}" @selected(old('source', $book->source?->value) === $source->value)>{{ $source->label() }}</option>
                    @endforeach
                </select>
                @error('source')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="format">Format <span class="text-[#c0392b]">*</span></label>
                <select id="format" name="format" class="{{ $inputClass }}" required>
                    @foreach ($formats as $format)
                        <option value="{{ $format->value }}" @selected(old('format', $book->format?->value) === $format->value)>{{ $format->label() }}</option>
                    @endforeach
                </select>
                @error('format')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="pages">Jumlah Halaman</label>
                <input id="pages" name="pages" type="number" min="1" value="{{ old('pages', $book->pages) }}" class="{{ $inputClass }}" placeholder="Contoh: 250">
                @error('pages')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div x-data="{
                raw: @js((string) old('price', $book->price ?? '')),
                display: '',
                init() {
                    this.raw = this.normalize(this.raw);
                    this.display = this.raw === '' ? '' : this.format(this.raw);
                },
                normalize(value) {
                    const cleaned = String(value).trim().replace(',', '.');
                    if (cleaned === '') return '';
                    const number = Number(cleaned);
                    return Number.isNaN(number) ? '' : number.toFixed(2);
                },
                format(value) {
                    const number = Number(value);
                    if (Number.isNaN(number)) return '';
                    return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(number);
                },
                onFocus() {
                    this.display = this.raw === '' ? '' : String(this.raw).replace('.', ',');
                },
                onInput(event) {
                    let value = event.target.value.replace(/[^\d,]/g, '');
                    const parts = value.split(',');
                    const integer = (parts[0] || '').replace(/^0+(?=\d)/, '');
                    const decimal = parts.length > 1 ? parts.slice(1).join('').slice(0, 2) : null;
                    const grouped = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    this.display = decimal === null ? grouped : grouped + ',' + decimal;
                    this.raw = integer === '' && decimal === null ? '' : (integer || '0') + (decimal ? '.' + decimal : '');
                },
                onBlur() {
                    if (this.raw === '') {
                        this.display = '';
                        return;
                    }
                    this.display = this.format(this.raw);
                }
            }">
                <label class="{{ $labelClass }}" for="price">Harga</label>
                <input type="hidden" name="price" value="{{ old('price', $book->price) }}" :value="raw">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[12px] font-medium text-[#606060]">Rp</span>
                    <input id="price" type="text" inputmode="decimal" :value="display" @focus="onFocus()" @input="onInput($event)" @blur="onBlur()" class="{{ $inputClass }} pl-8" placeholder="0,00">
                </div>
                @error('price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="book_file">Upload PDF</label>
                <input id="book_file" name="book_file" type="file" accept="application/pdf,.pdf" class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] file:mr-3 file:rounded-lg file:border-0 file:bg-[#E7F5F0] file:px-3 file:py-1 file:text-[11px] file:font-semibold file:text-[#23866F] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                <p class="mt-1 text-[11px] text-[#606060]">Maksimal 20 MB. File yang diunggah dipakai sebagai berkas online.</p>
                @error('book_file')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="{{ $labelClass }}" for="file_url">URL Berkas</label>
                <input id="file_url" name="file_url" type="text" value="{{ old('file_url', $book->file_url) }}" class="{{ $inputClass }}" placeholder="https://...">
                @if ($isEdit && $book->file_url)
                    <a href="{{ $book->file_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex text-[11px] font-medium text-[#2563EB] hover:underline">Lihat berkas saat ini</a>
                    <label class="mt-1 flex items-center gap-2 text-[11px] text-[#606060]">
                        <input type="checkbox" name="remove_file" value="1" class="h-3.5 w-3.5 rounded border-[#d8d8d8] text-[#C9402F] focus:ring-[#E8604F]" @checked(old('remove_file'))>
                        Hapus berkas tersimpan
                    </label>
                @endif
                @error('file_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                @error('remove_file')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e5e5] bg-white p-4">
        <h3 class="text-[13px] font-semibold text-[#0f0f0f]">Deskripsi</h3>
        <p class="mb-3 text-[11px] text-[#606060]">Sinopsis atau catatan tambahan (opsional).</p>
        <textarea id="description" name="description" rows="4" class="{{ $inputClass }}" placeholder="Deskripsi buku...">{{ old('description', $book->description) }}</textarea>
        @error('description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
    </div>

    <div x-show="publisherModal" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/45" @click="closePublisherModal()"></div>
        <div x-show="publisherModal" x-transition @keydown.escape.window="closePublisherModal()" @keydown.enter.prevent="savePublisher()" class="relative w-full max-w-md rounded-2xl border border-[#e5e5e5] bg-white p-5 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#C9402F]/10 text-[#C9402F]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
                    </span>
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#0f0f0f]">Tambah Penerbit Cepat</h3>
                        <p class="mt-0.5 text-[11px] text-[#606060]">Penerbit baru langsung terpilih pada form buku.</p>
                    </div>
                </div>
                <button type="button" @click="closePublisherModal()" class="rounded-lg p-1 text-[#909090] hover:bg-[#f2f2f2] hover:text-[#0f0f0f]" title="Tutup">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mt-4 space-y-3">
                <div>
                    <label class="block text-[12px] font-medium text-[#0f0f0f] mb-1" for="quick-publisher-name">Nama Penerbit <span class="text-[#c0392b]">*</span></label>
                    <input id="quick-publisher-name" x-ref="quickName" type="text" x-model="quick.name" class="{{ $inputClass }}" placeholder="Contoh: Pusat Kurikulum">
                    <p x-show="quickErrors.name" x-text="quickErrors.name" class="mt-1 text-[11px] text-[#c0392b]"></p>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-[12px] font-medium text-[#0f0f0f] mb-1" for="quick-publisher-city">Kota</label>
                        <input id="quick-publisher-city" type="text" x-model="quick.city" class="{{ $inputClass }}" placeholder="Contoh: Jakarta">
                        <p x-show="quickErrors.city" x-text="quickErrors.city" class="mt-1 text-[11px] text-[#c0392b]"></p>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-[#0f0f0f] mb-1" for="quick-publisher-phone">Telepon</label>
                        <input id="quick-publisher-phone" type="text" x-model="quick.phone" class="{{ $inputClass }}" placeholder="021-...">
                        <p x-show="quickErrors.phone" x-text="quickErrors.phone" class="mt-1 text-[11px] text-[#c0392b]"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-[#0f0f0f] mb-1" for="quick-publisher-email">Email</label>
                    <input id="quick-publisher-email" type="email" x-model="quick.email" class="{{ $inputClass }}" placeholder="kontak@penerbit.co.id">
                    <p x-show="quickErrors.email" x-text="quickErrors.email" class="mt-1 text-[11px] text-[#c0392b]"></p>
                </div>
                <p x-show="quickError" x-text="quickError" x-cloak class="rounded-lg border border-[#f3c9c2] bg-[#fdf2f1] px-3 py-2 text-[11px] font-medium text-[#c0392b]"></p>
            </div>

            <div class="mt-4 flex items-center justify-between gap-2">
                <a href="{{ route('publishers.create') }}" target="_blank" class="text-[11px] font-medium text-[#C9402F] hover:underline">Form lengkap</a>
                <div class="flex items-center gap-2">
                    <button type="button" @click="closePublisherModal()" class="rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</button>
                    <button type="button" @click="savePublisher()" :disabled="saving" class="inline-flex items-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728] disabled:cursor-not-allowed disabled:opacity-60">
                        <svg x-show="saving" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Penerbit'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('books.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f7f7f7]">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#b73728]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' }}
        </button>
    </div>
</form>
