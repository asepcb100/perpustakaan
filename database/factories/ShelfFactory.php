<?php

namespace Database\Factories;

use App\Models\Shelf;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shelf>
 */
class ShelfFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'RAK-' . fake()->unique()->bothify('##?'),
            'name' => 'Rak ' . fake()->word(),
            'location' => fake()->optional()->word(),
        ];
    }
}
