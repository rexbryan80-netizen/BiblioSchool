<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Members can see only their own borrowing records.
    public function index()
    {
        abort_if(auth()->user()->is_librarian, 403);

        $borrowings = Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    // Member requests a book.
    public function store(Book $book)
    {
        abort_if(auth()->user()->is_librarian, 403);

        $borrowing = DB::transaction(function () use ($book) {
            $lockedBook = Book::whereKey($book->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBook->available_copies < 1) {
                abort(422, 'This book is currently unavailable.');
            }

            $existingRequest = Borrowing::where('user_id', auth()->id())
                ->where('book_id', $lockedBook->id)
                ->whereIn('status', ['pending', 'approved'])
                ->whereNull('returned_at')
                ->exists();

            if ($existingRequest) {
                abort(422, 'You already have a pending request or active loan for this book.');
            }

            return Borrowing::create([
                'user_id' => auth()->id(),
                'book_id' => $lockedBook->id,
                'borrowed_at' => today(),
                'due_at' => today()->addDays(14),
                'status' => 'pending',
            ]);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Your borrowing request has been submitted.');
    }

    // Librarian sees all borrowing requests.
    public function librarianIndex()
    {
        $this->ensureLibrarian();

        $borrowings = Borrowing::with(['user', 'book', 'approver'])
            ->latest()
            ->paginate(15);

        return view('librarian.borrowings.index', compact('borrowings'));
    }

    // Librarian approves a pending request.
    public function approve(Borrowing $borrowing)
    {
        $this->ensureLibrarian();

        DB::transaction(function () use ($borrowing) {
            $request = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'pending') {
                abort(422, 'This request has already been reviewed.');
            }

            $book = Book::whereKey($request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->available_copies < 1) {
                abort(422, 'No available copies remain for this book.');
            }

            $book->decrement('available_copies');

            $request->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'reviewed_at' => now(),
                'borrowed_at' => today(),
                'due_at' => today()->addDays(14),
            ]);
        });

        return back()->with('success', 'Borrowing request approved.');
    }

    // Librarian rejects a pending request.
    public function reject(Borrowing $borrowing)
    {
        $this->ensureLibrarian();

        $updated = Borrowing::whereKey($borrowing->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

        if (!$updated) {
            return back()->withErrors([
                'borrowing' => 'This request has already been reviewed.',
            ]);
        }

        return back()->with('success', 'Borrowing request rejected.');
    }

    // Librarian records a returned book.
    public function markReturned(Borrowing $borrowing)
    {
        $this->ensureLibrarian();

        DB::transaction(function () use ($borrowing) {
            $request = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'approved' || $request->returned_at !== null) {
                abort(422, 'This borrowing cannot be marked as returned.');
            }

            $book = Book::whereKey($request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('available_copies');

            $request->update([
                'status' => 'returned',
                'returned_at' => today(),
            ]);
        });

        return back()->with('success', 'Book return recorded successfully.');
    }

    private function ensureLibrarian(): void
    {
        abort_unless(auth()->user()->is_librarian, 403);
    }
}