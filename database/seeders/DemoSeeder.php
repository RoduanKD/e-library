<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = Author::factory(5)->create();
        $publishers = Publisher::factory(5)->create();

        Book::factory(25)->sequence(
            fn ($sequence) => [
                'author_id' => $authors->random()->id,
                'publisher_id' => $publishers->random()->id,
            ]
        )->create();
    }
}
