<?php

namespace Database\Factories;

use App\Enums\BookCategory;
use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book> */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'category' => BookCategory::random()->value,
            'price' => $this->faker->randomFloat(2, 1, 500),
            'publisher_id' => Publisher::factory(),
            'author_id' => Author::factory(),
        ];
    }
}
