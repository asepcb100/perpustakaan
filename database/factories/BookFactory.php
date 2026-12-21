<?php

namespace Database\Factories;

use App\Enums\BookFormat;
use App\Enums\BookSource;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Shelf;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'shelf_id' => Shelf::factory(),
            'title' => fake()->sentence(3),
            'isbn' => fake()->optional()->isbn13(),
            'author' => fake()->name(),
            'publisher_id' => Publisher::factory(),
            'place_of_publication' => fake()->city(),
            'year' => (int) fake()->year(),
            'edition' => fake()->optional()->randomElement(['1', '2', 'Revisi']),
            'subject' => fake()->optional()->word(),
            'language' => 'Indonesia',
            'pages' => fake()->numberBetween(40, 400),
            'classification_code' => fake()->optional()->numerify('###.##'),
            'source' => BookSource::Lokal,
            'format' => BookFormat::Cetak,
            'grade_level' => fake()->optional()->randomElement(['SMP/MTs', 'SMA/SMK', 'Umum']),
            'cover_url' => null,
            'file_url' => null,
            'price' => fake()->randomFloat(2, 20000, 150000),
            'is_reference' => false,
            'description' => fake()->optional()->paragraph(),
        ];
    }
}
