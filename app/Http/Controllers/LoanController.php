<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Auth::user()->loans()->with('book')->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function borrow(Request $request, Book $book)
    {
        $request->validate([
            'loan_date' => 'required|date|after_or_equal:today',
            'due_date' => 'required|date|after:loan_date',
        ]);

        if ($book->availableCopies() <= 0) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Check if user already has pending request for this book
        $existingRequest = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Anda sudah mengajukan peminjaman untuk buku ini atau sedang meminjamnya.');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'loan_date' => $request->loan_date,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan peminjaman telah diajukan dan menunggu persetujuan admin.');
    }

    public function pickupBook(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->status !== 'approved') {
            return back()->with('error', 'Peminjaman ini belum disetujui.');
        }

        $loan->update(['status' => 'borrowed']);

        return back()->with('success', 'Buku berhasil diambil. Selamat membaca!');
    }

    public function adminIndex(Request $request)
    {
        $query = Loan::with(['user', 'book']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by user name or book title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('book', function($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', '%' . $search . '%');
                });
            });
        }

        $loans = $query->latest()->get();

        return view('admin.loans.index', compact('loans'));
    }

    public function approveLoan(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Permintaan peminjaman ini sudah diproses.');
        }

        // Check if book is still available
        if ($loan->book->availableCopies() <= 0) {
            $loan->update(['status' => 'rejected']);
            return back()->with('error', 'Buku tidak tersedia. Permintaan peminjaman ditolak.');
        }

        $loan->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Permintaan peminjaman telah disetujui.');
    }

    public function rejectLoan(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Permintaan peminjaman ini sudah diproses.');
        }

        $loan->update(['status' => 'rejected']);

        return back()->with('success', 'Permintaan peminjaman telah ditolak.');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->status !== 'borrowed' && $loan->status !== 'overdue') {
            return back()->with('error', 'Buku ini tidak sedang dipinjam.');
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now(),
            'fine' => $loan->calculateFine(),
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan. Terima kasih!');
    }
}