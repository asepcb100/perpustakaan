<?php

namespace Database\Factories;

use App\Models\FundingSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundingSource>
 */
class FundingSourceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'BOS-' . fake()->unique()->numerify('####'),
            'name' => 'BOS Reguler ' . fake()->year(),
            'fiscal_year' => (int) fake()->year(),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
