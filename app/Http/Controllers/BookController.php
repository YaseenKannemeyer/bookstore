<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * index() — Display a list of all books.
     * Supports optional category filtering via query string: /books?category=fiction
     */
    public function index(Request $request)
    {
        $category = $request->query('category');

        $books = $category
            ? Book::where('category', $category)->get()
            : Book::all();

        $categories = Book::select('category')->distinct()->pluck('category');

        return view('books', compact('books', 'categories', 'category'));
    }

    /**
     * show($id) — Display details for a single book.
     * Accepts an optional category parameter from the route.
     */
    public function show($id, $category = null)
    {
        // findOrFail automatically returns a 404 if the book doesn't exist
        $book = Book::findOrFail($id);

        return view('book-details', compact('book', 'category'));
    }
}