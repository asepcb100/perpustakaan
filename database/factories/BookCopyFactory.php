<?php

namespace Database\Factories;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BookCopy>
 */
class BookCopyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'inventory_number' => 'INV-' . fake()->unique()->numerify('######'),
            'barcode' => 'BK-' . fake()->unique()->numerify('######'),
            'qr_token' => Str::random(32),
            'acquisition_type' => 'pembelian',
            'received_at' => now()->toDateString(),
            'purchase_year' => (int) now()->year,
            'purchase_price' => fake()->randomFloat(2, 20000, 150000),
            'funding_source_id' => null,
            'donor_name' => null,
            'shelf_id' => null,
            'condition' => CopyCondition::Baik,
            'location' => CopyLocation::DiRak,
            'label_printed_at' => null,
            'notes' => null,
        ];
    }
}
