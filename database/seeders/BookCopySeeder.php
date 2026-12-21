<?php

namespace Database\Seeders;

use App\Enums\BookSource;
use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\MovementType;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\FundingSource;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookCopySeeder extends Seeder
{
    public function run(): void
    {
        $bos = FundingSource::query()->where('code', 'BOSREG-2026')->first();
        $hibah = FundingSource::query()->where('code', 'HIBAH')->first();
        $adminId = User::query()->where('email', 'admin@perpustakaan.sch.id')->value('id') ?? User::query()->value('id');

        $plans = [
            '9786020000001' => ['count' => 3, 'acquisition_type' => BookSource::Sibi->value, 'funding' => $bos, 'price' => 45000],
            '9786020000002' => ['count' => 3, 'acquisition_type' => BookSource::Sibi->value, 'funding' => $bos, 'price' => 48000],
            '9786020000003' => ['count' => 2, 'acquisition_type' => BookSource::Sibi->value, 'funding' => $bos, 'price' => 52000],
            '9789791227001' => ['count' => 2, 'acquisition_type' => 'pembelian', 'funding' => $bos, 'price' => 85000],
            '9786020324784' => ['count' => 2, 'acquisition_type' => 'pembelian', 'funding' => $bos, 'price' => 79000],
            '9786022991234' => ['count' => 2, 'acquisition_type' => 'hibah', 'funding' => $hibah, 'price' => 56000, 'donor_name' => 'Komite Sekolah'],
            '9786024345678' => ['count' => 1, 'acquisition_type' => 'pembelian', 'funding' => $bos, 'price' => 98000, 'condition' => CopyCondition::Baik, 'location' => CopyLocation::DiRak, 'notes' => 'Koleksi referensi, tidak dipinjamkan.'],
        ];

        foreach ($plans as $isbn => $plan) {
            $book = Book::query()->where('isbn', $isbn)->first();
            if (! $book) {
                continue;
            }

            for ($i = 1; $i <= $plan['count']; $i++) {
                $suffix = substr($isbn, -6);
                $barcode = sprintf('BK-%s-%02d', $suffix, $i);
                $inventory = sprintf('INV-%s-%02d', substr($isbn, -4), $i);

                $copy = BookCopy::withTrashed()->where('barcode', $barcode)->first();

                $payload = [
                    'book_id' => $book->id,
                    'inventory_number' => $inventory,
                    'barcode' => $barcode,
                    'qr_token' => $copy?->qr_token ?: Str::random(40),
                    'acquisition_type' => $plan['acquisition_type'],
                    'received_at' => now()->toDateString(),
                    'purchase_year' => (int) now()->year,
                    'purchase_price' => $plan['price'],
                    'funding_source_id' => $plan['funding']?->id,
                    'donor_name' => $plan['donor_name'] ?? null,
                    'shelf_id' => $book->shelf_id,
                    'condition' => $plan['condition'] ?? CopyCondition::Baik,
                    'location' => $plan['location'] ?? CopyLocation::DiRak,
                    'notes' => $plan['notes'] ?? null,
                ];

                if ($copy) {
                    $copy->fill($payload);
                    if ($copy->trashed()) {
                        $copy->restore();
                    }
                    $copy->save();
                } else {
                    // Avoid unique collisions with existing inventory numbers from other seeds.
                    if (BookCopy::withTrashed()->where('inventory_number', $inventory)->where('barcode', '!=', $barcode)->exists()) {
                        $payload['inventory_number'] = sprintf('INV-%s-%02d-%s', substr($isbn, -4), $i, strtoupper(Str::random(3)));
                    }
                    $copy = BookCopy::query()->create($payload);
                }

                $hasMovement = BookMovement::query()
                    ->where('book_copy_id', $copy->id)
                    ->where('movement_type', MovementType::Masuk)
                    ->exists();

                if (! $hasMovement) {
                    BookMovement::query()->create([
                        'book_copy_id' => $copy->id,
                        'user_id' => $adminId,
                        'movement_type' => MovementType::Masuk,
                        'from_location' => null,
                        'to_location' => $copy->location?->value ?? CopyLocation::DiRak->value,
                        'from_condition' => null,
                        'to_condition' => $copy->condition?->value ?? CopyCondition::Baik->value,
                        'notes' => 'Seeder: penerimaan/pengadaan awal eksemplar.',
                        'occurred_at' => $copy->received_at?->startOfDay() ?? now(),
                        'created_at' => now(),
                    ]);
                }
            }
        }
    }
}
