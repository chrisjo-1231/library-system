<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class OpacController extends Controller
{
    public function index(Request $request)
{
       $books = Book::where('available_quantity', '>', 0)->get();

    return view('opac.index', compact('books'));
}
public function search(Request $request)
{
     $q = $request->q;

    $books = Book::where('title', 'LIKE', "%$q%")
        ->orWhere('author', 'LIKE', "%$q%")
        ->orWhere('isbn', 'LIKE', "%$q%")
        ->paginate(10);

    return view('opac.index', compact('books'));
}
public function show($id)
{
    $book = Book::findOrFail($id);
    return view('opac.show', compact('book'));
}


}

