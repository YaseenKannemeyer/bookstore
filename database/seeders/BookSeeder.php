<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([

            // Fiction
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'category' => 'fiction',
                'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for Daisy Buchanan.',
                'price' => 12.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'category' => 'fiction',
                'description' => 'A novel about racial injustice in the Deep South.',
                'price' => 14.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'fiction',
                'description' => 'A dystopian novel about totalitarian surveillance.',
                'price' => 13.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'category' => 'fiction',
                'description' => 'A story about teenage rebellion and identity.',
                'price' => 11.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Technology
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'technology',
                'description' => 'A handbook of agile software craftsmanship.',
                'price' => 29.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt & David Thomas',
                'category' => 'technology',
                'description' => 'Journey to mastery in software development.',
                'price' => 32.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'You Don’t Know JS',
                'author' => 'Kyle Simpson',
                'category' => 'technology',
                'description' => 'Deep dive into JavaScript core mechanisms.',
                'price' => 24.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma et al.',
                'category' => 'technology',
                'description' => 'Elements of reusable object-oriented software.',
                'price' => 39.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Sci-Fi
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'category' => 'sci-fi',
                'description' => 'Epic science fiction saga on the desert planet Arrakis.',
                'price' => 18.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Foundation',
                'author' => 'Isaac Asimov',
                'category' => 'sci-fi',
                'description' => 'A story about the fall and rise of civilizations.',
                'price' => 16.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Neuromancer',
                'author' => 'William Gibson',
                'category' => 'sci-fi',
                'description' => 'Cyberpunk novel that coined the concept of cyberspace.',
                'price' => 15.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Fantasy
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'category' => 'fantasy',
                'description' => 'Bilbo Baggins’ unexpected journey.',
                'price' => 14.49,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Harry Potter and the Sorcerer’s Stone',
                'author' => 'J.K. Rowling',
                'category' => 'fantasy',
                'description' => 'The beginning of Harry Potter’s magical journey.',
                'price' => 19.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Business / Self-help
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'self-help',
                'description' => 'Build good habits and break bad ones.',
                'price' => 21.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'category' => 'business',
                'description' => 'Lessons on financial literacy and investing.',
                'price' => 17.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Lean Startup',
                'author' => 'Eric Ries',
                'category' => 'business',
                'description' => 'How to build a startup efficiently.',
                'price' => 26.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // History
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'category' => 'history',
                'description' => 'A brief history of humankind.',
                'price' => 22.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Guns, Germs, and Steel',
                'author' => 'Jared Diamond',
                'category' => 'history',
                'description' => 'The fates of human societies.',
                'price' => 20.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Psychology
            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'category' => 'psychology',
                'description' => 'Exploration of human decision-making.',
                'price' => 23.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Power of Habit',
                'author' => 'Charles Duhigg',
                'category' => 'psychology',
                'description' => 'Why we do what we do in life and business.',
                'price' => 18.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}