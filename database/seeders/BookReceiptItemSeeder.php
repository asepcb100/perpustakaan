<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookReceipt;
use App\Models\BookReceiptItem;
use App\Models\ProcurementRequestItem;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class BookReceiptItemSeeder extends Seeder
{
    public function run(): void
    {
        $receipt1 = BookReceipt::query()->where('receipt_number', 'BR-202604-0001')->first();
        $receipt2 = BookReceipt::query()->where('receipt_number', 'BR-202604-0002')->first();

        $rak7 = Shelf::query()->where('code', 'R-01')->first();
        $rakFiksi = Shelf::query()->where('code', 'R-03')->first();
        $rak8 = Shelf::query()->where('code', 'R-02')->first();

        $bookBindo = Book::query()->where('isbn', '9786020000001')->first();
        $bookMtk = Book::query()->where('isbn', '9786020000002')->first();
        $bookLaskar = Book::query()->where('isbn', '9789791227001')->first();
        $bookIps = Book::query()->where('isbn', '9786022991234')->first();

        $reqBindo = ProcurementRequestItem::query()->where('title', 'Bahasa Indonesia Kelas VII')->first();
        $reqMtk = ProcurementRequestItem::query()->where('title', 'Matematika Kelas VII')->first();
        $reqLaskar = ProcurementRequestItem::query()->where('title', 'Laskar Pelangi')->first();

        $items = [
            [
                'receipt' => $receipt1,
                'book' => $bookBindo,
                'request_item' => $reqBindo,
                'qty_good' => 30,
                'qty_damaged' => 0,
                'unit_price' => 45000,
                'shelf' => $rak7,
            ],
            [
                'receipt' => $receipt1,
                'book' => $bookMtk,
                'request_item' => $reqMtk,
                'qty_good' => 28,
                'qty_damaged' => 2,
                'unit_price' => 48000,
                'shelf' => $rak7,
            ],
            [
                'receipt' => $receipt2,
                'book' => $bookLaskar,
                'request_item' => $reqLaskar,
                'qty_good' => 5,
                'qty_damaged' => 0,
                'unit_price' => 85000,
                'shelf' => $rakFiksi,
            ],
            [
                'receipt' => $receipt2,
                'book' => $bookIps,
                'request_item' => null,
                'qty_good' => 2,
                'qty_damaged' => 0,
                'unit_price' => 56000,
                'shelf' => $rak8,
            ],
        ];

        foreach ($items as $item) {
            if (! $item['receipt'] || ! $item['book']) {
                continue;
            }

            $existing = BookReceiptItem::query()
                ->where('receipt_id', $item['receipt']->id)
                ->where('book_id', $item['book']->id)
                ->first();

            $payload = [
                'receipt_id' => $item['receipt']->id,
                'book_id' => $item['book']->id,
                'request_item_id' => $item['request_item']?->id,
                'qty_good' => $item['qty_good'],
                'qty_damaged' => $item['qty_damaged'],
                'unit_price' => $item['unit_price'],
                'shelf_id' => $item['shelf']?->id,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                BookReceiptItem::query()->create($payload);
            }
        }
    }
}
