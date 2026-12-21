<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_no' => 'LN-' . now()->format('Ymd') . '-' . fake()->unique()->numerify('####'),
            'member_id' => Member::factory(),
            'user_id' => User::factory(),
            'loan_date' => now()->toDateString(),
            'loan_type' => 'reguler',
            'status' => 'dipinjam',
            'notes' => null,
        ];
    }
}
