<?php

namespace Database\Seeders;

use App\Enums\BookFormat;
use App\Enums\BookSource;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $pak = Category::query()->where('code', 'PAK')->first();
        $sastra = Category::query()->where('code', '800')->first();
        $sains = Category::query()->where('code', '500')->first();
        $sosial = Category::query()->where('code', '300')->first();

        $rak7 = Shelf::query()->where('code', 'R-01')->first();
        $rak8 = Shelf::query()->where('code', 'R-02')->first();
        $rakFiksi = Shelf::query()->where('code', 'R-03')->first();

        $puskur = Publisher::query()->where('name', 'Pusat Kurikulum')->first();
        $erlangga = Publisher::query()->where('name', 'Erlangga')->first();
        $bentang = Publisher::query()->where('name', 'Bentang Pustaka')->first();
        $gramedia = Publisher::query()->where('name', 'Gramedia Pustaka Utama')->first();
        $yudhistira = Publisher::query()->where('name', 'Yudhistira')->first();

        $books = [
            [
                'isbn' => '9786020000001',
                'title' => 'Bahasa Indonesia Kelas VII',
                'author' => 'Kemendikbudristek',
                'publisher_id' => $puskur?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2023,
                'edition' => 'Revisi',
                'subject' => 'Bahasa Indonesia',
                'language' => 'Indonesia',
                'pages' => 280,
                'classification_code' => '400',
                'source' => BookSource::Sibi,
                'format' => BookFormat::Cetak,
                'grade_level' => 'SMP/MTs Kelas VII',
                'category_id' => $pak?->id,
                'shelf_id' => $rak7?->id,
                'price' => 45000,
                'is_reference' => false,
                'description' => 'Buku paket Bahasa Indonesia Kurikulum Merdeka untuk kelas VII.',
            ],
            [
                'isbn' => '9786020000002',
                'title' => 'Matematika Kelas VII',
                'author' => 'Kemendikbudristek',
                'publisher_id' => $puskur?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2023,
                'edition' => 'Revisi',
                'subject' => 'Matematika',
                'language' => 'Indonesia',
                'pages' => 320,
                'classification_code' => '510',
                'source' => BookSource::Sibi,
                'format' => BookFormat::Cetak,
                'grade_level' => 'SMP/MTs Kelas VII',
                'category_id' => $pak?->id,
                'shelf_id' => $rak7?->id,
                'price' => 48000,
                'is_reference' => false,
                'description' => 'Buku paket Matematika Kurikulum Merdeka untuk kelas VII.',
            ],
            [
                'isbn' => '9786020000003',
                'title' => 'IPA Kelas VIII',
                'author' => 'Kemendikbudristek',
                'publisher_id' => $puskur?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2024,
                'edition' => '1',
                'subject' => 'Ilmu Pengetahuan Alam',
                'language' => 'Indonesia',
                'pages' => 340,
                'classification_code' => '500',
                'source' => BookSource::Sibi,
                'format' => BookFormat::Cetak,
                'grade_level' => 'SMP/MTs Kelas VIII',
                'category_id' => $sains?->id,
                'shelf_id' => $rak8?->id,
                'price' => 52000,
                'is_reference' => false,
                'description' => 'Buku paket IPA Kurikulum Merdeka untuk kelas VIII.',
            ],
            [
                'isbn' => '9789791227001',
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher_id' => $bentang?->id,
                'place_of_publication' => 'Yogyakarta',
                'year' => 2005,
                'edition' => '1',
                'subject' => 'Novel',
                'language' => 'Indonesia',
                'pages' => 529,
                'classification_code' => '899.221',
                'source' => BookSource::Lokal,
                'format' => BookFormat::Cetak,
                'grade_level' => 'Umum',
                'category_id' => $sastra?->id,
                'shelf_id' => $rakFiksi?->id,
                'price' => 85000,
                'is_reference' => false,
                'description' => 'Novel tentang perjuangan anak-anak Belitung dalam menempuh pendidikan.',
            ],
            [
                'isbn' => '9786020324784',
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'publisher_id' => $gramedia?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2009,
                'edition' => '1',
                'subject' => 'Novel',
                'language' => 'Indonesia',
                'pages' => 424,
                'classification_code' => '899.221',
                'source' => BookSource::Lokal,
                'format' => BookFormat::Cetak,
                'grade_level' => 'Umum',
                'category_id' => $sastra?->id,
                'shelf_id' => $rakFiksi?->id,
                'price' => 79000,
                'is_reference' => false,
                'description' => 'Novel inspiratif tentang kehidupan santri di pondok pesantren.',
            ],
            [
                'isbn' => '9786022991234',
                'title' => 'IPS Terpadu Kelas VIII',
                'author' => 'Tim Yudhistira',
                'publisher_id' => $yudhistira?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2022,
                'edition' => '2',
                'subject' => 'Ilmu Pengetahuan Sosial',
                'language' => 'Indonesia',
                'pages' => 296,
                'classification_code' => '300',
                'source' => BookSource::Lokal,
                'format' => BookFormat::Cetak,
                'grade_level' => 'SMP/MTs Kelas VIII',
                'category_id' => $sosial?->id,
                'shelf_id' => $rak8?->id,
                'price' => 56000,
                'is_reference' => false,
                'description' => 'Buku pendamping IPS terpadu untuk siswa kelas VIII.',
            ],
            [
                'isbn' => '9786024345678',
                'title' => 'Ensiklopedia Sains Junior',
                'author' => 'Tim Erlangga',
                'publisher_id' => $erlangga?->id,
                'place_of_publication' => 'Jakarta',
                'year' => 2021,
                'edition' => '1',
                'subject' => 'Sains Umum',
                'language' => 'Indonesia',
                'pages' => 192,
                'classification_code' => '503',
                'source' => BookSource::Lokal,
                'format' => BookFormat::Cetak,
                'grade_level' => 'Umum',
                'category_id' => $sains?->id,
                'shelf_id' => $rakFiksi?->id,
                'price' => 98000,
                'is_reference' => true,
                'description' => 'Ensiklopedia sains ringkas untuk rujukan siswa.',
            ],
        ];

        foreach ($books as $data) {
            $isbn = $data['isbn'];
            $existing = Book::withTrashed()->where('isbn', $isbn)->first();
            $slug = Book::makeUniqueSlug($data['title'], $existing?->id);

            $payload = $data + ['slug' => $slug];

            if ($existing) {
                $existing->fill($payload);
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->save();
            } else {
                Book::query()->create($payload);
            }
        }
    }
}
