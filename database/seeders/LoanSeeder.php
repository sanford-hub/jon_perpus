<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample loans
        $users = User::all();
        $books = Book::all();

        if ($users->count() > 0 && $books->count() > 0) {
            // Check if loan already exists to avoid duplicates
            if (!Loan::where('user_id', $users->first()->id)
                    ->where('book_id', $books->first()->id)
                    ->where('status', 'borrowed')
                    ->exists()) {
                Loan::create([
                    'user_id' => $users->first()->id,
                    'book_id' => $books->first()->id,
                    'loan_date' => now()->subDays(5),
                    'due_date' => now()->addDays(2),
                    'status' => 'borrowed',
                ]);
            }
        }
    }
}