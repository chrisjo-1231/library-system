<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Circulation;
use App\Models\Book;
use App\Models\Patron;

class CirculationController extends Controller
{
    public function index()
    {
        $circulations = Circulation::with('book','patron')->latest()->get();
        return view('admin.circulation.index', compact('circulations'));
    }

    public function create()
    {
        $books = Book::where('available_quantity', '>', 0)->get();
        $patrons = Patron::all();

        return view('admin.circulation.create', compact('books', 'patrons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id'   => 'required|exists:books,id',
            'patron_id' => 'required|exists:patrons,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'This book is not available');
        }

        Circulation::create([
            'book_id'     => $book->id,
            'patron_id'   => $request->patron_id,
            'borrow_date' => now(),
            'status'      => 'Borrowed',
        ]);

        $book->decrement('available_quantity');

        return redirect()->route('admin.circulation.index')
                         ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook($id)
    {
        $circulation = Circulation::findOrFail($id);

        $circulation->update([
            'return_date' => now(),
            'status'      => 'Returned'
        ]);

        $book = Book::find($circulation->book_id);
        $book->increment('available_quantity');

        return redirect()->route('admin.circulation.index')
                         ->with('success', 'Book returned successfully!');
    }
}