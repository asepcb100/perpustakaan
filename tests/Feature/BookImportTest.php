<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use App\Models\Publisher;
use App\Models\Shelf;
use App\Models\User;
use App\Support\BookImport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function importCsv(string $title, string $isbn): string
{
    $handle = fopen('php://temp', 'r+');
    fputcsv($handle, array_values(BookImport::columns()), ',', '"', '');
    fputcsv($handle, [
        $title,
        $isbn,
        'Penulis Impor',
        'Penerbit Impor',
        'Bandung',
        '2024',
        'Edisi 1',
        'Fiksi',
        'Indonesia',
        '120',
        'F',
        'lokal',
        'cetak',
        'Kelas 4',
        '75000',
        'tidak',
        'Kategori Impor',
        'RAK-IMP',
        '',
        'Deskripsi buku impor.',
        '',
        '',
    ], ',', '"', '');
    rewind($handle);
    $csv = stream_get_contents($handle);
    fclose($handle);

    return $csv;
}

it('previews and imports books with automatic relations', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->createWithContent('buku-impor.csv', importCsv('Buku Impor', '9998887776665'));

    $this->actingAs($user)
        ->post(route('books.import.preview'), ['file' => $file])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('books.import.create'));

    $this->actingAs($user)
        ->get(route('books.import.create'))
        ->assertOk()
        ->assertSee('Preview Import');

    $this->actingAs($user)
        ->getJson(route('books.import.preview-data'))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.valid', true)
        ->assertJsonPath('data.0.title', 'Buku Impor')
        ->assertJsonPath('data.0.publisher', 'Penerbit Impor')
        ->assertJsonPath('data.0.category', 'Kategori Impor')
        ->assertJsonPath('data.0.shelf', 'RAK-IMP');

    $this->actingAs($user)
        ->post(route('books.import.store'))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    expect(Book::where('title', 'Buku Impor')->exists())->toBeTrue()
        ->and(Publisher::where('name', 'Penerbit Impor')->exists())->toBeTrue()
        ->and(Category::where('name', 'Kategori Impor')->exists())->toBeTrue()
        ->and(Shelf::where('code', 'RAK-IMP')->exists())->toBeTrue()
        ->and(ImportLog::where('type', 'books')->where('success_rows', 1)->exists())->toBeTrue();

    expect(Storage::disk('local')->allFiles('imports/books'))->toBeEmpty();
});

it('downloads the import template', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('books.import.template'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
        ->assertDownload('template-import-buku.xlsx');
});

it('imports 500 rows at once', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $handle = fopen('php://temp', 'r+');
    fputcsv($handle, array_values(BookImport::columns()), ',', '"', '');

    for ($i = 1; $i <= 500; $i++) {
        fputcsv($handle, ['Buku '.$i, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''], ',', '"', '');
    }

    rewind($handle);
    $csv = stream_get_contents($handle);
    fclose($handle);

    $file = UploadedFile::fake()->createWithContent('lima-ratus.csv', $csv);

    $this->actingAs($user)
        ->post(route('books.import.preview'), ['file' => $file])
        ->assertSessionHasNoErrors();

    $this->actingAs($user)
        ->post(route('books.import.store'))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    expect(Book::count())->toBe(500)
        ->and(ImportLog::where('type', 'books')->where('success_rows', 500)->exists())->toBeTrue();

    expect(Storage::disk('local')->allFiles('imports/books'))->toBeEmpty();
});

it('rejects files with more than 500 data rows', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $handle = fopen('php://temp', 'r+');
    fputcsv($handle, array_values(BookImport::columns()), ',', '"', '');

    for ($i = 1; $i <= 501; $i++) {
        fputcsv($handle, ['Buku '.$i, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''], ',', '"', '');
    }

    rewind($handle);
    $csv = stream_get_contents($handle);
    fclose($handle);

    $file = UploadedFile::fake()->createWithContent('terlalu-banyak.csv', $csv);

    $this->actingAs($user)
        ->post(route('books.import.preview'), ['file' => $file])
        ->assertSessionHasErrors('file');

    expect(Book::count())->toBe(0);
});
