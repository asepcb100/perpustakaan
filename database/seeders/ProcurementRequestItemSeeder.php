<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use Illuminate\Database\Seeder;

class ProcurementRequestItemSeeder extends Seeder
{
    public function run(): void
    {
        $pr1 = ProcurementRequest::query()->where('number', 'PR-202604-0001')->first();
        $pr2 = ProcurementRequest::query()->where('number', 'PR-202604-0002')->first();

        $bookBindo = Book::query()->where('isbn', '9786020000001')->first();
        $bookMtk = Book::query()->where('isbn', '9786020000002')->first();
        $bookLaskar = Book::query()->where('isbn', '9789791227001')->first();
        $bookNegeri5 = Book::query()->where('isbn', '9786020324784')->first();

        $items = [
            [
                'request' => $pr1,
                'book' => $bookBindo,
                'title' => $bookBindo?->title ?? 'Bahasa Indonesia Kelas VII',
                'isbn' => $bookBindo?->isbn ?? '9786020000001',
                'publisher' => $bookBindo?->publisher?->name ?? 'Pusat Kurikulum',
                'qty_requested' => 30,
                'est_price' => 45000,
            ],
            [
                'request' => $pr1,
                'book' => $bookMtk,
                'title' => $bookMtk?->title ?? 'Matematika Kelas VII',
                'isbn' => $bookMtk?->isbn ?? '9786020000002',
                'publisher' => $bookMtk?->publisher?->name ?? 'Pusat Kurikulum',
                'qty_requested' => 30,
                'est_price' => 48000,
            ],
            [
                'request' => $pr2,
                'book' => $bookLaskar,
                'title' => $bookLaskar?->title ?? 'Laskar Pelangi',
                'isbn' => $bookLaskar?->isbn ?? '9789791227001',
                'publisher' => $bookLaskar?->publisher?->name ?? 'Bentang Pustaka',
                'qty_requested' => 5,
                'est_price' => 85000,
            ],
            [
                'request' => $pr2,
                'book' => $bookNegeri5,
                'title' => $bookNegeri5?->title ?? 'Negeri 5 Menara',
                'isbn' => $bookNegeri5?->isbn ?? '9786020324784',
                'publisher' => $bookNegeri5?->publisher?->name ?? 'Gramedia Pustaka Utama',
                'qty_requested' => 5,
                'est_price' => 79000,
            ],
        ];

        foreach ($items as $item) {
            if (! $item['request']) {
                continue;
            }

            $existing = ProcurementRequestItem::query()
                ->where('request_id', $item['request']->id)
                ->where('title', $item['title'])
                ->first();

            $payload = [
                'request_id' => $item['request']->id,
                'book_id' => $item['book']?->id,
                'title' => $item['title'],
                'isbn' => $item['isbn'],
                'publisher' => $item['publisher'],
                'qty_requested' => $item['qty_requested'],
                'est_price' => $item['est_price'],
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                ProcurementRequestItem::query()->create($payload);
            }
        }
    }
}
