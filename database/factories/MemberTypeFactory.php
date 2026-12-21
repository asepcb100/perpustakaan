<?php

namespace Database\Factories;

use App\Models\MemberType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MemberType>
 */
class MemberTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Siswa',
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'max_borrow' => 3,
            'borrow_days' => 7,
            'max_renewals' => 1,
            'fine_per_day' => 1000,
            'is_active' => true,
        ];
    }
}
