<?php

namespace App\Http\Controllers;

use App\Support\BookImport;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use RuntimeException;

class BookImportController extends Controller
{
    public function __construct(private BookImport $importer) {}

    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'books',
        ];
    }

    public function create()
    {
        $stored = $this->importer->stored();
        $preview = null;

        if ($stored !== null) {
            try {
                $preview = $this->importer->preview($stored);
            } catch (RuntimeException $exception) {
                $this->importer->forgetStoredFile();

                return redirect()
                    ->route('books.import.create')
                    ->with('error', $exception->getMessage());
            }
        }

        return view('modules.books.import', array_merge($this->shellData(), [
            'stored' => $stored,
            'preview' => $preview,
            'columns' => BookImport::columns(),
            'maxRows' => BookImport::MAX_ROWS,
        ]));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt,xlsx', 'max:10240'],
        ], [
            'file.required' => 'Pilih file yang akan diimpor.',
            'file.file' => 'File tidak valid.',
            'file.extensions' => 'Format file harus CSV, TXT, atau XLSX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            $stored = $this->importer->storeUpload($request->file('file'));
            $this->importer->preview($stored);
        } catch (RuntimeException $exception) {
            $this->importer->forgetStoredFile();

            return back()
                ->withErrors(['file' => $exception->getMessage()])
                ->withInput();
        }

        return redirect()->route('books.import.create');
    }

    public function previewData(Request $request)
    {
        $stored = $this->importer->stored();

        if ($stored === null) {
            return response()->json([
                'data' => [],
                'meta' => ['total' => 0, 'filtered' => 0, 'page' => 1, 'per_page' => 25, 'last_page' => 1],
            ]);
        }

        try {
            $preview = $this->importer->preview($stored);
        } catch (RuntimeException $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }

        $rows = $preview['rows'];
        $status = $request->string('status')->toString();
        $search = mb_strtolower(trim($request->string('q')->toString()));

        if ($status === 'valid') {
            $rows = array_values(array_filter($rows, fn ($r) => $r['valid']));
        } elseif ($status === 'invalid') {
            $rows = array_values(array_filter($rows, fn ($r) => ! $r['valid']));
        }

        if ($search !== '') {
            $rows = array_values(array_filter($rows, function ($r) use ($search) {
                $hay = mb_strtolower(implode(' ', [
                    $r['data']['title'] ?? '',
                    $r['data']['author'] ?? '',
                    $r['data']['isbn'] ?? '',
                    $r['data']['publisher'] ?? '',
                    $r['data']['category'] ?? '',
                    $r['data']['shelf'] ?? '',
                    implode(' ', $r['errors'] ?? []),
                ]));

                return str_contains($hay, $search);
            }));
        }

        $total = $preview['total'];
        $filtered = count($rows);
        $perPage = max(10, min(100, (int) $request->integer('per_page', 25)));
        $page = max(1, (int) $request->integer('page', 1));
        $lastPage = max(1, (int) ceil($filtered / $perPage));
        $page = min($page, $lastPage);
        $slice = array_slice($rows, ($page - 1) * $perPage, $perPage);

        $data = array_map(function ($row) {
            return [
                'line' => $row['line'],
                'title' => $row['data']['title'] ?: '(tanpa judul)',
                'author' => $row['data']['author'] ?: 'Tanpa penulis',
                'isbn' => $row['data']['isbn'],
                'publisher' => $row['data']['publisher'] ?: '-',
                'category' => $row['data']['category'] ?: '-',
                'shelf' => $row['data']['shelf'] ?: '-',
                'copies_count' => $row['data']['copies_count'] ?? 1,
                'valid' => $row['valid'],
                'errors' => $row['errors'],
                'publisher_new' => $row['publisher_new'],
                'category_new' => $row['category_new'],
                'shelf_new' => $row['shelf_new'],
            ];
        }, $slice);

        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $total,
                'filtered' => $filtered,
                'page' => $page,
                'per_page' => $perPage,
                'last_page' => $lastPage,
                'from' => $filtered === 0 ? 0 : (($page - 1) * $perPage) + 1,
                'to' => min($page * $perPage, $filtered),
                'valid' => $preview['valid'],
                'invalid' => $preview['invalid'],
            ],
        ]);
    }

    public function store()
    {
        $stored = $this->importer->stored();

        if ($stored === null) {
            return redirect()
                ->route('books.import.create')
                ->with('error', 'Preview impor tidak ditemukan. Silakan unggah file kembali.');
        }

        try {
            $result = $this->importer->import($stored);
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('books.import.create')
                ->with('error', 'Impor gagal: '.$exception->getMessage());
        }

        if ($result['success'] === 0) {
            return redirect()
                ->route('books.import.create')
                ->with('error', 'Tidak ada baris valid yang bisa diimpor. Periksa kembali file Anda.');
        }

        $message = $result['success'].' buku berhasil diimpor.';

        if (($result['copies_created'] ?? 0) > 0) {
            $message .= ' '.$result['copies_created'].' eksemplar otomatis dibuat (barcode/QR/inventaris).';
        }

        if ($result['failed'] > 0) {
            $message .= ' '.$result['failed'].' baris dilewati karena tidak valid.';
        }

        return redirect()
            ->route('books.index')
            ->with('success', $message);
    }

    public function cancel()
    {
        $this->importer->forgetStoredFile();

        return redirect()
            ->route('books.import.create')
            ->with('success', 'Preview impor dibatalkan.');
    }

    public function template()
    {
        $headers = array_values(BookImport::columns());
        $example = [
            'Contoh Buku Cerita Rakyat',
            '9786020000001',
            'Nama Penulis',
            'Penerbit Contoh',
            'Bandung',
            '2024',
            'Edisi 1',
            'Bahasa dan Sastra',
            'Indonesia',
            '120',
            'F',
            'lokal',
            'cetak',
            'Kelas 4',
            '75000',
            'tidak',
            'Fiksi',
            'R-01',
            '1',
            'Deskripsi singkat buku.',
            '',
            '',
        ];

        $content = $this->buildTemplateXlsx([$headers, $example]);

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, 'template-import-buku.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildTemplateXlsx(array $rows): string
    {
        $temp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new \ZipArchive();
        $zip->open($temp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Template Buku" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'</cellXfs>'
            .'</styleSheet>');

        $sheetRows = '';
        foreach ($rows as $rIndex => $row) {
            $sheetRows .= '<row r="'.($rIndex + 1).'">';
            foreach (array_values($row) as $cIndex => $value) {
                $cellRef = $this->xlsxColumnLetter($cIndex).($rIndex + 1);
                $style = $rIndex === 0 ? ' s="1"' : '';
                $escaped = htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $sheetRows .= '<c r="'.$cellRef.'" t="inlineStr"'.$style.'><is><t xml:space="preserve">'.$escaped.'</t></is></c>';
            }
            $sheetRows .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetData>'.$sheetRows.'</sheetData>'
            .'</worksheet>');

        $zip->close();
        $content = file_get_contents($temp) ?: '';
        @unlink($temp);

        return $content;
    }

    private function xlsxColumnLetter(int $index): string
    {
        $index++;
        $letter = '';
        while ($index > 0) {
            $index--;
            $letter = chr(65 + ($index % 26)).$letter;
            $index = intdiv($index, 26);
        }

        return $letter;
    }
}
