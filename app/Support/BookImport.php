<?php

namespace App\Support;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\MovementType;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\Category;
use App\Models\ImportLog;
use App\Models\Publisher;
use App\Models\Shelf;
use DOMDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use ZipArchive;

class BookImport
{
    public const MAX_ROWS = 500;

    private const SESSION_KEY = 'books_import';

    private const HEADERS = [
        'title' => 'Judul',
        'isbn' => 'ISBN',
        'author' => 'Penulis',
        'publisher' => 'Penerbit',
        'place_of_publication' => 'Kota Terbit',
        'year' => 'Tahun',
        'edition' => 'Edisi',
        'subject' => 'Subjek',
        'language' => 'Bahasa',
        'pages' => 'Halaman',
        'classification_code' => 'Klasifikasi',
        'source' => 'Sumber',
        'format' => 'Format',
        'grade_level' => 'Jenjang',
        'price' => 'Harga',
        'is_reference' => 'Referensi',
        'category' => 'Kategori',
        'shelf' => 'Rak',
        'copies_count' => 'Jumlah Eksemplar',
        'description' => 'Deskripsi',
        'cover_url' => 'Sampul URL',
        'file_url' => 'File URL',
    ];

    private const ALIASES = [
        'judul' => 'title',
        'title' => 'title',
        'judul_buku' => 'title',
        'nama_buku' => 'title',
        'isbn' => 'isbn',
        'nomor_isbn' => 'isbn',
        'penulis' => 'author',
        'author' => 'author',
        'pengarang' => 'author',
        'penerbit' => 'publisher',
        'publisher' => 'publisher',
        'nama_penerbit' => 'publisher',
        'kota_terbit' => 'place_of_publication',
        'tempat_terbit' => 'place_of_publication',
        'place_of_publication' => 'place_of_publication',
        'kota' => 'place_of_publication',
        'tahun' => 'year',
        'tahun_terbit' => 'year',
        'year' => 'year',
        'edisi' => 'edition',
        'edition' => 'edition',
        'subjek' => 'subject',
        'subject' => 'subject',
        'bahasa' => 'language',
        'language' => 'language',
        'halaman' => 'pages',
        'jumlah_halaman' => 'pages',
        'pages' => 'pages',
        'klasifikasi' => 'classification_code',
        'kode_klasifikasi' => 'classification_code',
        'classification' => 'classification_code',
        'classification_code' => 'classification_code',
        'sumber' => 'source',
        'source' => 'source',
        'format' => 'format',
        'bentuk' => 'format',
        'jenjang' => 'grade_level',
        'kelas' => 'grade_level',
        'grade' => 'grade_level',
        'grade_level' => 'grade_level',
        'harga' => 'price',
        'price' => 'price',
        'referensi' => 'is_reference',
        'buku_referensi' => 'is_reference',
        'is_reference' => 'is_reference',
        'kategori' => 'category',
        'category' => 'category',
        'rak' => 'shelf',
        'shelf' => 'shelf',
        'kode_rak' => 'shelf',
        'jumlah_eksemplar' => 'copies_count',
        'eksemplar' => 'copies_count',
        'jumlah' => 'copies_count',
        'copies' => 'copies_count',
        'copies_count' => 'copies_count',
        'deskripsi' => 'description',
        'description' => 'description',
        'keterangan' => 'description',
        'sampul_url' => 'cover_url',
        'cover_url' => 'cover_url',
        'cover' => 'cover_url',
        'sampul' => 'cover_url',
        'file_url' => 'file_url',
        'berkas_url' => 'file_url',
        'tautan_file' => 'file_url',
        'file' => 'file_url',
    ];

    public static function columns(): array
    {
        return self::HEADERS;
    }

    public function storeUpload(UploadedFile $file): array
    {
        $this->forgetStoredFile();

        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'txt') {
            $extension = 'csv';
        }

        $path = $file->storeAs('imports/books', (string) Str::uuid().'.'.$extension, 'local');

        if (! is_string($path)) {
            throw new RuntimeException('File gagal disimpan. Silakan coba lagi.');
        }

        $stored = [
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'extension' => $extension,
        ];

        session([self::SESSION_KEY => $stored]);

        return $stored;
    }

    public function stored(): ?array
    {
        $stored = session(self::SESSION_KEY);

        if (! is_array($stored) || empty($stored['path'])) {
            return null;
        }

        if (! Storage::disk('local')->exists($stored['path'])) {
            session()->forget(self::SESSION_KEY);

            return null;
        }

        return $stored;
    }

    public function forgetStoredFile(): void
    {
        $stored = session(self::SESSION_KEY);

        if (is_array($stored) && ! empty($stored['path'])) {
            Storage::disk('local')->delete($stored['path']);
        }

        session()->forget(self::SESSION_KEY);
    }

    public function preview(array $stored): array
    {
        return $this->analyze($stored);
    }

    public function import(array $stored): array
    {
        $analysis = $this->analyze($stored);
        $validRows = array_values(array_filter($analysis['rows'], fn (array $row) => $row['valid']));

        $created = ['publishers' => [], 'categories' => [], 'shelves' => []];
        $inserted = 0;
        $insertedCopies = 0;

        if ($validRows !== []) {
            DB::transaction(function () use ($validRows, &$created, &$inserted, &$insertedCopies) {
                $publisherMap = $this->publisherMap();
                $categoryMap = $this->categoryMap();
                $shelfMap = $this->shelfMap();
                $now = now();
                $books = [];
                $copyRows = [];
                $movementRows = [];
                $usedInventory = [];
                $usedBarcode = [];
                $usedQr = [];

                foreach ($validRows as $row) {
                    $data = $row['data'];
                    $bookId = (string) Str::uuid();
                    $shelfId = $this->resolveShelf($data['shelf'], $shelfMap, $created);

                    $books[] = [
                        'id' => $bookId,
                        'category_id' => $this->resolveCategory($data['category'], $categoryMap, $created),
                        'shelf_id' => $shelfId,
                        'title' => $data['title'],
                        'slug' => Book::makeUniqueSlug($data['title']),
                        'isbn' => $data['isbn'],
                        'author' => $data['author'],
                        'publisher_id' => $this->resolvePublisher($data['publisher'], $publisherMap, $created),
                        'place_of_publication' => $data['place_of_publication'],
                        'year' => $data['year'],
                        'edition' => $data['edition'],
                        'subject' => $data['subject'],
                        'language' => $data['language'],
                        'pages' => $data['pages'],
                        'classification_code' => $data['classification_code'],
                        'source' => $data['source'],
                        'format' => $data['format'],
                        'grade_level' => $data['grade_level'],
                        'cover_url' => $data['cover_url'],
                        'file_url' => $data['file_url'],
                        'price' => $data['price'],
                        'is_reference' => $data['is_reference'],
                        'description' => $data['description'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    $copiesCount = max(0, (int) ($data['copies_count'] ?? 1));
                    for ($i = 0; $i < $copiesCount; $i++) {
                        $copyId = (string) Str::uuid();
                        $inventory = $this->nextInventoryNumber($usedInventory);
                        $barcode = $this->nextBarcode($usedBarcode);
                        $qrToken = $this->nextQrToken($usedQr);

                        $copyRows[] = [
                            'id' => $copyId,
                            'book_id' => $bookId,
                            'inventory_number' => $inventory,
                            'barcode' => $barcode,
                            'qr_token' => $qrToken,
                            'acquisition_type' => 'pembelian',
                            'received_at' => $now->toDateString(),
                            'purchase_year' => null,
                            'purchase_price' => $data['price'],
                            'funding_source_id' => null,
                            'donor_name' => null,
                            'shelf_id' => $shelfId,
                            'condition' => CopyCondition::Baik->value,
                            'location' => CopyLocation::DiRak->value,
                            'label_printed_at' => null,
                            'notes' => 'Dibuat otomatis dari impor buku.',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        $movementRows[] = [
                            'id' => (string) Str::uuid(),
                            'book_copy_id' => $copyId,
                            'user_id' => auth()->id(),
                            'movement_type' => MovementType::Masuk->value,
                            'from_location' => null,
                            'to_location' => CopyLocation::DiRak->value,
                            'from_condition' => null,
                            'to_condition' => CopyCondition::Baik->value,
                            'loan_item_id' => null,
                            'receipt_id' => null,
                            'write_off_id' => null,
                            'notes' => 'Eksemplar dibuat otomatis dari impor buku.',
                            'occurred_at' => $now,
                            'created_at' => $now,
                        ];
                    }
                }

                foreach (array_chunk($books, 200) as $chunk) {
                    Book::insert($chunk);
                }
                foreach (array_chunk($copyRows, 200) as $chunk) {
                    BookCopy::insert($chunk);
                }
                foreach (array_chunk($movementRows, 200) as $chunk) {
                    BookMovement::insert($chunk);
                }

                $inserted = count($books);
                $insertedCopies = count($copyRows);
            });
        }

        $failedRows = array_values(array_filter($analysis['rows'], fn (array $row) => ! $row['valid']));

        $log = ImportLog::create([
            'user_id' => auth()->id(),
            'type' => 'books',
            'filename' => $stored['name'],
            'total_rows' => $analysis['total'],
            'success_rows' => $inserted,
            'failed_rows' => count($failedRows),
            'meta' => [
                'new_publishers' => $created['publishers'],
                'new_categories' => $created['categories'],
                'new_shelves' => $created['shelves'],
                'copies_created' => $insertedCopies,
                'errors' => array_map(fn (array $row) => [
                    'line' => $row['line'],
                    'title' => $row['data']['title'],
                    'errors' => $row['errors'],
                ], array_slice($failedRows, 0, 100)),
            ],
            'note' => $this->logNote($inserted, count($failedRows), $created, $insertedCopies),
        ]);

        $this->forgetStoredFile();

        return [
            'success' => $inserted,
            'failed' => count($failedRows),
            'total' => $analysis['total'],
            'copies_created' => $insertedCopies,
            'filename' => $stored['name'],
            'log_id' => $log->id,
        ];
    }

    private function analyze(array $stored): array
    {
        $table = $this->readTable($stored);
        $existingPublishers = $this->publisherMap();
        $existingCategories = $this->categoryMap();
        $existingShelves = $this->shelfMap();
        $existingIsbn = $this->existingIsbnSet();
        $seenIsbn = [];
        $rows = [];

        foreach ($table['rows'] as $row) {
            $errors = [];
            $data = $this->normalizeRow($row['data'], $errors);
            $validator = Validator::make($data, $this->rules(), $this->messages());

            foreach ($validator->errors()->all() as $message) {
                $errors[] = $message;
            }

            if ($data['isbn'] !== null) {
                if (isset($seenIsbn[$data['isbn']])) {
                    $errors[] = 'ISBN duplikat dengan baris '.$seenIsbn[$data['isbn']].'.';
                } elseif (isset($existingIsbn[$data['isbn']])) {
                    $errors[] = 'ISBN sudah terdaftar di database.';
                }
            }

            $errors = array_values(array_unique($errors));
            $valid = $errors === [];

            if ($valid && $data['isbn'] !== null) {
                $seenIsbn[$data['isbn']] = $row['line'];
            }

            $rows[] = [
                'line' => $row['line'],
                'data' => $data,
                'errors' => $errors,
                'valid' => $valid,
                'publisher_new' => false,
                'category_new' => false,
                'shelf_new' => false,
            ];
        }

        $validRows = array_values(array_filter($rows, fn (array $row) => $row['valid']));
        $newPublishers = $this->newRelationNames($validRows, 'publisher', array_keys($existingPublishers));
        $newCategories = $this->newRelationNames($validRows, 'category', array_keys($existingCategories));
        $newShelves = $this->newRelationNames($validRows, 'shelf', array_keys($existingShelves));

        $newPublisherKeys = array_fill_keys(array_map('mb_strtolower', $newPublishers), true);
        $newCategoryKeys = array_fill_keys(array_map('mb_strtolower', $newCategories), true);
        $newShelfKeys = array_fill_keys(array_map('mb_strtolower', $newShelves), true);

        foreach ($rows as &$row) {
            $row['publisher_new'] = $row['data']['publisher'] !== null
                && isset($newPublisherKeys[mb_strtolower($row['data']['publisher'])]);
            $row['category_new'] = $row['data']['category'] !== null
                && isset($newCategoryKeys[mb_strtolower($row['data']['category'])]);
            $row['shelf_new'] = $row['data']['shelf'] !== null
                && isset($newShelfKeys[mb_strtolower($row['data']['shelf'])]);
        }
        unset($row);

        return [
            'rows' => $rows,
            'ignored' => $table['ignored'],
            'total' => count($rows),
            'valid' => count($validRows),
            'invalid' => count($rows) - count($validRows),
            'new_publishers' => $newPublishers,
            'new_categories' => $newCategories,
            'new_shelves' => $newShelves,
        ];
    }

    private function readTable(array $stored): array
    {
        $path = Storage::disk('local')->path($stored['path']);
        $rawRows = ($stored['extension'] ?? 'csv') === 'xlsx'
            ? $this->readXlsx($path)
            : $this->readCsv($path);

        $rawRows = array_values(array_filter($rawRows, fn (array $row) => ! $this->isEmptyRow($row['cells'])));

        if ($rawRows === []) {
            throw new RuntimeException('File tidak berisi data.');
        }

        $header = array_shift($rawRows);
        $map = [];
        $ignored = [];

        foreach ($header['cells'] as $index => $value) {
            $key = $this->normalizeHeader($value);

            if ($key === '') {
                continue;
            }

            $canonical = self::ALIASES[$key] ?? null;

            if ($canonical === null) {
                $ignored[] = trim((string) $value);
            } else {
                $map[$index] = $canonical;
            }
        }

        if (! in_array('title', $map, true)) {
            throw new RuntimeException('Kolom "Judul" tidak ditemukan. Gunakan template impor yang disediakan.');
        }

        $rows = [];

        foreach ($rawRows as $raw) {
            $data = [];

            foreach ($map as $index => $canonical) {
                $data[$canonical] = $this->cleanCell($raw['cells'][$index] ?? '');
            }

            if ($this->isEmptyRow($data)) {
                continue;
            }

            $rows[] = ['line' => $raw['line'], 'data' => $data];

            if (count($rows) > self::MAX_ROWS) {
                throw new RuntimeException('Maksimal '.self::MAX_ROWS.' baris per file. Pecah file menjadi beberapa bagian.');
            }
        }

        if ($rows === []) {
            throw new RuntimeException('Tidak ada baris data yang bisa dibaca.');
        }

        return ['rows' => $rows, 'ignored' => $ignored];
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $firstLine = '';

        while (($line = fgets($handle)) !== false) {
            if (trim($line) !== '') {
                $firstLine = $line;
                break;
            }
        }

        rewind($handle);
        $delimiter = $this->detectDelimiter($firstLine);
        $rows = [];
        $lineNumber = 0;

        while (($cells = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $lineNumber++;

            if ($cells === [null]) {
                continue;
            }

            $rows[] = [
                'line' => $lineNumber,
                'cells' => array_map(fn ($cell) => $this->cleanCell($cell ?? ''), $cells),
            ];
        }

        fclose($handle);

        return $rows;
    }

    private function readXlsx(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('File XLSX tidak dapat dibaca.');
        }

        try {
            $shared = $this->readSharedStrings($zip);
            $sheetPath = $this->firstSheetPath($zip);
            $xml = $zip->getFromName($sheetPath);

            if ($xml === false) {
                throw new RuntimeException('Sheet pertama tidak ditemukan.');
            }

            $document = new DOMDocument;

            if (! @$document->loadXML($xml)) {
                throw new RuntimeException('Isi sheet XLSX tidak valid.');
            }

            $rows = [];

            foreach ($document->getElementsByTagName('row') as $rowNode) {
                $line = (int) $rowNode->getAttribute('r');
                $cells = [];

                foreach ($rowNode->getElementsByTagName('c') as $cellNode) {
                    $index = $this->columnIndex($cellNode->getAttribute('r'));
                    $type = $cellNode->getAttribute('t');
                    $value = '';

                    if ($type === 'inlineStr') {
                        foreach ($cellNode->getElementsByTagName('t') as $textNode) {
                            $value .= $textNode->textContent;
                        }
                    } else {
                        $valueNode = $cellNode->getElementsByTagName('v')->item(0);
                        $value = $valueNode ? $valueNode->textContent : '';

                        if ($type === 's') {
                            $value = $shared[(int) $value] ?? '';
                        }
                    }

                    $cells[$index] = $this->cleanCell($value);
                }

                if ($line <= 0) {
                    $line = count($rows) + 1;
                }

                $rows[] = ['line' => $line, 'cells' => $cells];
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    private function readSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $document = new DOMDocument;

        if (! @$document->loadXML($xml)) {
            return [];
        }

        $strings = [];

        foreach ($document->getElementsByTagName('si') as $item) {
            $value = '';

            foreach ($item->getElementsByTagName('t') as $textNode) {
                $value .= $textNode->textContent;
            }

            $strings[] = $value;
        }

        return $strings;
    }

    private function firstSheetPath(ZipArchive $zip): string
    {
        $workbook = $zip->getFromName('xl/workbook.xml');

        if ($workbook !== false) {
            $document = new DOMDocument;

            if (@$document->loadXML($workbook)) {
                $sheet = $document->getElementsByTagName('sheet')->item(0);
                $relationshipId = null;

                if ($sheet) {
                    foreach ($sheet->attributes as $attribute) {
                        if ($attribute->localName === 'id') {
                            $relationshipId = $attribute->value;
                            break;
                        }
                    }
                }

                if ($relationshipId !== null) {
                    $relationships = $zip->getFromName('xl/_rels/workbook.xml.rels');

                    if ($relationships !== false) {
                        $relationshipDocument = new DOMDocument;

                        if (@$relationshipDocument->loadXML($relationships)) {
                            foreach ($relationshipDocument->getElementsByTagName('Relationship') as $relationship) {
                                if ($relationship->getAttribute('Id') === $relationshipId) {
                                    $target = str_replace('\\', '/', $relationship->getAttribute('Target'));
                                    $target = ltrim($target, '/');

                                    if (str_starts_with($target, 'xl/')) {
                                        return $target;
                                    }

                                    if (str_starts_with($target, '../')) {
                                        return 'xl/'.ltrim(substr($target, 3), '/');
                                    }

                                    return 'xl/'.$target;
                                }
                            }
                        }
                    }
                }
            }
        }

        if ($zip->locateName('xl/worksheets/sheet1.xml') !== false) {
            return 'xl/worksheets/sheet1.xml';
        }

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);

            if (str_starts_with($name, 'xl/worksheets/') && str_ends_with($name, '.xml')) {
                return $name;
            }
        }

        throw new RuntimeException('Sheet pertama tidak ditemukan.');
    }

    private function columnIndex(string $reference): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($reference));
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max(0, $index - 1);
    }

    private function detectDelimiter(string $line): string
    {
        $counts = [
            ',' => substr_count($line, ','),
            ';' => substr_count($line, ';'),
            "\t" => substr_count($line, "\t"),
        ];

        arsort($counts);

        return (string) array_key_first($counts);
    }

    private function normalizeHeader(string $value): string
    {
        $value = mb_strtolower($this->cleanCell($value));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value) ?? '';

        return trim($value, '_');
    }

    private function cleanCell(string $value): string
    {
        if ($value !== '' && ! mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
        }

        $value = preg_replace('/^\xEF\xBB\xBF/', '', $value) ?? $value;

        return trim($value);
    }

    private function isEmptyRow(array $cells): bool
    {
        foreach ($cells as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function normalizeRow(array $raw, array &$errors): array
    {
        $source = mb_strtolower(trim((string) ($raw['source'] ?? '')));
        $sourceMap = [
            '' => 'lokal',
            'lokal' => 'lokal',
            'local' => 'lokal',
            'l' => 'lokal',
            'sibi' => 'sibi',
            's' => 'sibi',
        ];

        if (! array_key_exists($source, $sourceMap)) {
            $errors[] = 'Sumber harus lokal atau sibi.';
        }

        $format = mb_strtolower(trim((string) ($raw['format'] ?? '')));
        $formatMap = [
            '' => 'cetak',
            'cetak' => 'cetak',
            'print' => 'cetak',
            'buku' => 'cetak',
            'fisik' => 'cetak',
            'pdf' => 'pdf',
            'e-book' => 'pdf',
            'ebook' => 'pdf',
            'digital' => 'pdf',
            'audio' => 'audio',
            'audiobook' => 'audio',
        ];

        if (! array_key_exists($format, $formatMap)) {
            $errors[] = 'Format harus cetak, pdf, atau audio.';
        }

        $copiesCount = $this->normalizeInteger($raw['copies_count'] ?? '', 'Jumlah eksemplar', $errors);
        if ($copiesCount === null && trim((string) ($raw['copies_count'] ?? '')) === '') {
            $copiesCount = 1;
        }
        if ($copiesCount !== null && ($copiesCount < 0 || $copiesCount > 200)) {
            $errors[] = 'Jumlah eksemplar harus antara 0 sampai 200.';
        }

        return [
            'title' => trim((string) ($raw['title'] ?? '')),
            'isbn' => $this->normalizeIsbn($raw['isbn'] ?? ''),
            'author' => $this->nullable($raw['author'] ?? ''),
            'publisher' => $this->nullable($raw['publisher'] ?? ''),
            'place_of_publication' => $this->nullable($raw['place_of_publication'] ?? ''),
            'year' => $this->normalizeInteger($raw['year'] ?? '', 'Tahun', $errors),
            'edition' => $this->nullable($raw['edition'] ?? ''),
            'subject' => $this->nullable($raw['subject'] ?? ''),
            'language' => $this->nullable($raw['language'] ?? '') ?? 'Indonesia',
            'pages' => $this->normalizeInteger($raw['pages'] ?? '', 'Halaman', $errors),
            'classification_code' => $this->nullable($raw['classification_code'] ?? ''),
            'source' => $sourceMap[$source] ?? 'lokal',
            'format' => $formatMap[$format] ?? 'cetak',
            'grade_level' => $this->nullable($raw['grade_level'] ?? ''),
            'price' => $this->normalizePrice($raw['price'] ?? '', $errors),
            'is_reference' => $this->normalizeBoolean($raw['is_reference'] ?? '', $errors),
            'category' => $this->nullable($raw['category'] ?? ''),
            'shelf' => $this->nullable($raw['shelf'] ?? ''),
            'copies_count' => $copiesCount ?? 1,
            'description' => $this->nullable($raw['description'] ?? ''),
            'cover_url' => $this->nullable($raw['cover_url'] ?? ''),
            'file_url' => $this->nullable($raw['file_url'] ?? ''),
        ];
    }

    private function normalizeIsbn(string $value): ?string
    {
        $value = strtoupper(preg_replace('/[^0-9Xx]/', '', $value) ?? '');

        return $value === '' ? null : $value;
    }

    private function normalizeInteger(string $value, string $label, array &$errors): ?int
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (is_numeric($value) && (float) $value === (float) (int) $value) {
            return (int) $value;
        }

        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $value) === 1) {
            return (int) str_replace('.', '', $value);
        }

        $errors[] = $label.' harus berupa angka bulat.';

        return null;
    }

    private function normalizePrice(string $value, array &$errors): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $value = preg_replace('/[^\d,.\-]/', '', $value) ?? '';

        if ($value === '' || $value === '-') {
            $errors[] = 'Harga tidak valid.';

            return null;
        }

        if (str_contains($value, ',')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $value) === 1) {
            $value = str_replace('.', '', $value);
        }

        if (! is_numeric($value) || (float) $value < 0) {
            $errors[] = 'Harga tidak valid.';

            return null;
        }

        return number_format((float) $value, 2, '.', '');
    }

    private function normalizeBoolean(string $value, array &$errors): bool
    {
        $value = mb_strtolower(trim($value));

        if ($value === '') {
            return false;
        }

        if (in_array($value, ['1', 'ya', 'y', 'yes', 'true', 'benar', 'referensi'], true)) {
            return true;
        }

        if (in_array($value, ['0', 'tidak', 't', 'no', 'n', 'false', 'salah'], true)) {
            return false;
        }

        $errors[] = 'Referensi harus ya atau tidak.';

        return false;
    }

    private function nullable(string $value): ?string
    {
        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'place_of_publication' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'edition' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:30'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'classification_code' => ['nullable', 'string', 'max:50'],
            'source' => ['required', Rule::in(['lokal', 'sibi'])],
            'format' => ['required', Rule::in(['cetak', 'pdf', 'audio'])],
            'grade_level' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'is_reference' => ['boolean'],
            'category' => ['nullable', 'string', 'max:255'],
            'shelf' => ['nullable', 'string', 'max:30'],
            'copies_count' => ['required', 'integer', 'min:0', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover_url' => ['nullable', 'string', 'max:2048'],
            'file_url' => ['nullable', 'string', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'isbn.max' => 'ISBN maksimal 30 karakter.',
            'year.integer' => 'Tahun harus berupa angka.',
            'year.min' => 'Tahun minimal 1000.',
            'year.max' => 'Tahun maksimal 2100.',
            'pages.integer' => 'Halaman harus berupa angka.',
            'pages.min' => 'Halaman minimal 1.',
            'pages.max' => 'Halaman maksimal 100000.',
            'shelf.max' => 'Kode rak maksimal 30 karakter.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'price.max' => 'Harga terlalu besar.',
        ];
    }

    private function existingIsbnSet(): array
    {
        $set = [];

        foreach (Book::withTrashed()->whereNotNull('isbn')->pluck('isbn') as $isbn) {
            $normalized = $this->normalizeIsbn((string) $isbn);

            if ($normalized !== null) {
                $set[$normalized] = true;
            }
        }

        return $set;
    }

    private function publisherMap(): array
    {
        $map = [];

        foreach (Publisher::query()->get(['id', 'name']) as $publisher) {
            $map[mb_strtolower($publisher->name)] = $publisher->id;
        }

        return $map;
    }

    private function categoryMap(): array
    {
        $map = [];

        foreach (Category::query()->get(['id', 'name']) as $category) {
            $map[mb_strtolower($category->name)] = $category->id;
        }

        return $map;
    }

    private function shelfMap(): array
    {
        $map = [];

        foreach (Shelf::query()->get(['id', 'code']) as $shelf) {
            $map[mb_strtolower($shelf->code)] = $shelf->id;
        }

        return $map;
    }

    private function resolvePublisher(?string $name, array &$map, array &$created): ?string
    {
        if ($name === null) {
            return null;
        }

        $key = mb_strtolower($name);

        if (isset($map[$key])) {
            return $map[$key];
        }

        $publisher = Publisher::create(['name' => $name]);
        $map[$key] = $publisher->id;
        $created['publishers'][] = $publisher->name;

        return $publisher->id;
    }

    private function resolveCategory(?string $name, array &$map, array &$created): ?string
    {
        if ($name === null) {
            return null;
        }

        $key = mb_strtolower($name);

        if (isset($map[$key])) {
            return $map[$key];
        }

        $category = Category::create(['name' => $name]);
        $map[$key] = $category->id;
        $created['categories'][] = $category->name;

        return $category->id;
    }

    private function resolveShelf(?string $code, array &$map, array &$created): ?string
    {
        if ($code === null) {
            return null;
        }

        $key = mb_strtolower($code);

        if (isset($map[$key])) {
            return $map[$key];
        }

        $shelf = Shelf::create(['code' => $code, 'name' => $code]);
        $map[$key] = $shelf->id;
        $created['shelves'][] = $shelf->code;

        return $shelf->id;
    }

    private function newRelationNames(array $rows, string $key, array $existingKeys): array
    {
        $existing = array_fill_keys($existingKeys, true);
        $names = [];

        foreach ($rows as $row) {
            $value = $row['data'][$key];

            if ($value === null) {
                continue;
            }

            $normalized = mb_strtolower($value);

            if (! isset($existing[$normalized])) {
                $names[$normalized] = $value;
            }
        }

        return array_values($names);
    }

    private function logNote(int $success, int $failed, array $created, int $copiesCreated = 0): string
    {
        $note = "Impor buku: {$success} berhasil, {$failed} gagal.";

        if ($copiesCreated > 0) {
            $note .= " Eksemplar dibuat: {$copiesCreated}.";
        }

        $relations = array_filter([
            count($created['publishers']) > 0 ? count($created['publishers']).' penerbit' : null,
            count($created['categories']) > 0 ? count($created['categories']).' kategori' : null,
            count($created['shelves']) > 0 ? count($created['shelves']).' rak' : null,
        ]);

        if ($relations !== []) {
            $note .= ' Relasi baru: '.implode(', ', $relations).'.';
        }

        return $note;
    }

    private function nextInventoryNumber(array &$used): string
    {
        $year = now()->year;
        $sequence = BookCopy::withTrashed()->whereYear('created_at', $year)->count() + 1 + count(array_filter($used, fn ($v) => str_starts_with($v, "INV-{$year}-")));

        do {
            $number = sprintf('INV-%d-%04d', $year, $sequence);
            $sequence++;
        } while (isset($used[$number]) || BookCopy::withTrashed()->where('inventory_number', $number)->exists());

        $used[$number] = true;

        return $number;
    }

    private function nextBarcode(array &$used): string
    {
        do {
            $barcode = 'BK-'.strtoupper(Str::random(10));
        } while (isset($used[$barcode]) || BookCopy::withTrashed()->where('barcode', $barcode)->exists());

        $used[$barcode] = true;

        return $barcode;
    }

    private function nextQrToken(array &$used): string
    {
        do {
            $token = Str::random(40);
        } while (isset($used[$token]) || BookCopy::withTrashed()->where('qr_token', $token)->exists());

        $used[$token] = true;

        return $token;
    }
}
