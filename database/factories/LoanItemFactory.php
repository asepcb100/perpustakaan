<?php

namespace Database\Factories;

use App\Enums\LoanStatus;
use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\LoanItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoanItem>
 */
class LoanItemFactory extends Factory
{
    public function definition(): array
    {
        $due = now()->addDays(7);
        return [
            'loan_id' => Loan::factory(),
            'book_copy_id' => BookCopy::factory(),
            'due_date' => $due->toDateString(),
            'due_date_original' => $due->toDateString(),
            'returned_at' => null,
            'returned_by' => null,
            'renewal_count' => 0,
            'status' => LoanStatus::Dipinjam,
            'return_condition' => null,
            'adjust_note' => null,
            'notes' => null,
        ];
    }
}
