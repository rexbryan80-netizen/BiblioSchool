
<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC WELCOME PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| MEMBER DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    // Redirect librarians to their dashboard
    if ($user->is_librarian) {
        return redirect()->route('librarian.dashboard');
    }

    // Only approved loans that have not been returned
    $activeBorrowings = Borrowing::with('book')
        ->where('user_id', $user->id)
        ->where('status', 'approved')
        ->whereNull('returned_at')
        ->latest()
        ->get();

    $continueReading = $activeBorrowings;

    $nextDue = $activeBorrowings
        ->filter(fn ($borrowing) => $borrowing->due_at !== null)
        ->sortBy('due_at')
        ->first();

    $recommended = Book::where('available_copies', '>', 0)
        ->latest()
        ->take(4)
        ->get();

    $stats = [
        'active' => $activeBorrowings->count(),

        'overdue' => $activeBorrowings
            ->filter(fn ($borrowing) => $borrowing->isOverdue())
            ->count(),

        'returned' => Borrowing::where('user_id', $user->id)
            ->where('status', 'returned')
            ->count(),

        'reviews' => 0,
    ];

    return view('dashboard', [
        'stats' => $stats,
        'activeBorrowings' => $activeBorrowings,
        'continueReading' => $continueReading,
        'recommended' => $recommended,
        'nextDue' => $nextDue,
    ]);

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| MEMBER BORROWING ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // View personal borrowing history
    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');

    // Request to borrow a book
    Route::post('/books/{book}/borrow', [BorrowingController::class, 'store'])
        ->name('books.borrow');

});

/*
|--------------------------------------------------------------------------
| PROFILE MANAGEMENT
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| LIBRARIAN ONLY ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'librarian'])->group(function () {

    // Librarian dashboard
    Route::get('/librarian/dashboard', function () {

        return view('librarian.dashboard', [
            'totalBooks' => Book::count(),
            'availableBooks' => Book::where('available_copies', '>', 0)->count(),
            'totalCopies' => Book::sum('total_copies'),
        ]);

    })->name('librarian.dashboard');

    // Manage borrowing requests
    Route::get('/librarian/borrowings', [BorrowingController::class, 'librarianIndex'])
        ->name('librarian.borrowings.index');

    Route::post('/librarian/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])
        ->name('librarian.borrowings.approve');

    Route::post('/librarian/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])
        ->name('librarian.borrowings.reject');

    Route::post('/librarian/borrowings/{borrowing}/return', [BorrowingController::class, 'markReturned'])
        ->name('librarian.borrowings.return');

    // Create book
    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.create');

    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    // Edit book
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->name('books.edit');

    Route::put('/books/{book}', [BookController::class, 'update'])
        ->name('books.update');

    // Delete book
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

});

/*
|--------------------------------------------------------------------------
| BOOK CATALOGUE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/books', [BookController::class, 'index'])
        ->name('books.index');

});

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
