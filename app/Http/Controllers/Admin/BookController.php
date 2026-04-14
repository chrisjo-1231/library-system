<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

 public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'quantity' => 'required|integer|min:1',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    // Upload cover
    $coverImagePath = null;

    if ($request->hasFile('cover_image')) {
        $coverImagePath = $request->file('cover_image')
                                  ->store('book_covers', 'public');
    }

    // Auto-generate barcode
    $barcode = $request->barcode;
    if (!$barcode) {
        $last = Book::latest()->first();
        $num = $last ? (int) substr($last->barcode, 2) + 1 : 1;
        $barcode = 'BK' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // SINGLE create only
    Book::create([
        'barcode' => $barcode,
        'cover_image' => $coverImagePath,
        'category' => $request->category,
        'isbn' => $request->isbn,
        'title' => $request->title,
        'author' => $request->author,
        'year_published' => $request->year_published,
        'edition' => $request->edition,
        'publication_name' => $request->publication_name,
        'publisher_place' => $request->publisher_place,
        'subject' => $request->subject,
        'call_number' => $request->call_number,
        'quantity' => $request->quantity,
        'available_quantity' => $request->quantity
    ]);

    return redirect()->route('admin.books.index')
        ->with('success', 'Book added successfully');
}
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'isbn' => 'nullable|unique:books,isbn,' . $book->id,
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'nullable',
            'year_published' => 'nullable|digits:4',
            'edition' => 'nullable',
            'publication_name' => 'nullable',
            'publisher_place' => 'nullable',
            'subject' => 'nullable',
            'call_number' => 'nullable',
            'content' => 'nullable',
            'category' => 'nullable',
            'quantity' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($book->quantity != $validated['quantity']) {
            $validated['available_quantity'] = $validated['quantity'];
        }

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')
                                               ->store('book_covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')
                         ->with('success', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
                         ->with('success', 'Book deleted successfully.');
    }
}