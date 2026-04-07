<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title'       => 'The Great Gatsby',
                'author'      => 'F. Scott Fitzgerald',
                'category'    => 'fiction',
                'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for Daisy Buchanan.',
                'price'       => 12.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Clean Code',
                'author'      => 'Robert C. Martin',
                'category'    => 'technology',
                'description' => 'A handbook of agile software craftsmanship.',
                'price'       => 29.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'To Kill a Mockingbird',
                'author'      => 'Harper Lee',
                'category'    => 'fiction',
                'description' => 'The story of racial injustice and childhood innocence in the American South.',
                'price'       => 14.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Dune',
                'author'      => 'Frank Herbert',
                'category'    => 'sci-fi',
                'description' => 'An epic science fiction novel set in a distant future amidst a feudal society.',
                'price'       => 18.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}