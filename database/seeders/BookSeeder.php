<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::firstOrCreate(
            ['isbn' => '9780747532699'],
            [
                'title' => 'Harry Potter and The Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'description' => 'The first novel in the Harry Potter series follows Harry Potter, a young wizard who discovers his magical heritage on his eleventh birthday.',
                'year_published' => 1998,
                'quantity' => 5,
                'publisher' => 'Bloomsbury Publishing',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780547928227'],
            [
                'title' => 'The Lord of the Rings: The Fellowship of the Ring',
                'author' => 'J.R.R. Tolkien',
                'description' => 'The first volume in J.R.R. Tolkien\'s epic masterpiece, The Lord of the Rings, follows a humble hobbit named Frodo Baggins.',
                'year_published' => 1954,
                'quantity' => 3,
                'publisher' => 'Houghton Mifflin',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780451524935'],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'description' => 'A dystopian novel set in a totalitarian state and follows Winston Smith, a man who attempts to rebel against the authoritarian regime.',
                'year_published' => 1949,
                'quantity' => 7,
                'publisher' => 'Secker and Warburg',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780061120084'],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South, told through the eyes of a young girl named Scout.',
                'year_published' => 1960,
                'quantity' => 4,
                'publisher' => 'J.B. Lippincott',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780743273565'],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'description' => 'A classic American novel of the Jazz Age that has been acclaimed by generations of readers and is widely taught in schools.',
                'year_published' => 1925,
                'quantity' => 6,
                'publisher' => 'Scribner',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780141439518'],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'description' => 'A romantic novel of manners written by Jane Austen in 1813. The novel follows the character development of Elizabeth Bennet.',
                'year_published' => 1813,
                'quantity' => 8,
                'publisher' => 'T. Egerton of the Military Library',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780316769174'],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'description' => 'A satirical novel that tells the story of teenager Holden Caulfield who decides to leave his boarding school.',
                'year_published' => 1951,
                'quantity' => 5,
                'publisher' => 'Little, Brown and Company',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780141439556'],
            [
                'title' => 'Wuthering Heights',
                'author' => 'Emily Brontë',
                'description' => 'A wild, passionate story of the love between Cathy and Heathcliff and the revenge that follows.',
                'year_published' => 1847,
                'quantity' => 3,
                'publisher' => 'Thomas Cautley Newby',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780141441146'],
            [
                'title' => 'Jane Eyre',
                'author' => 'Charlotte Brontë',
                'description' => 'A novel following the experiences of its protagonist, including her growth to adulthood and her love for Mr. Rochester.',
                'year_published' => 1847,
                'quantity' => 4,
                'publisher' => 'Smith, Elder and Co.',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780547928424'],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'description' => 'A fantasy novel and prequel to The Lord of the Rings. It follows the protagonist, Bilbo Baggins, a hobbit.',
                'year_published' => 1937,
                'quantity' => 6,
                'publisher' => 'George Allen & Unwin',
            ]
        );
    }
}
