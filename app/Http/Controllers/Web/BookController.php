<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Author;
use App\Models\BookCategory;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'category'])->paginate(15);
        return view('books.index', compact('books'));
    }

    public function show(Book $book)
    {
        // Added this method for book details view
        $book->load(['author', 'category', 'borrowedBooks']);  // Load relationships
        return view('books.show', compact('book'));
    }

    public function create()
    {
        return view('books.create', [
            'authors' => Author::all(),
            'categories' => BookCategory::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|string|max:255|unique:books,book_id',  // Enhanced; now matches form
            'title' => 'required|string|max:255',
            'author_id' => 'required|integer|exists:authors,id',
            'publisher' => 'nullable|string|max:255',
            'edition' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255|unique:books,isbn',  // Nullable but unique if provided
            'category_id' => 'required|integer|exists:book_categories,id'
        ]);

        Book::create($data);
        return redirect()->route('books.index')->with('success', 'Book added!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'authors' => Author::all(),
            'categories' => BookCategory::all()
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'book_id' => 'required|string|max:255|unique:books,book_id,' . $book->id,  // Added; ignores current book
            'title' => 'required|string|max:255',
            'author_id' => 'required|integer|exists:authors,id',
            'publisher' => 'nullable|string|max:255',
            'edition' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255|unique:books,isbn,' . $book->id,  // Ignores current
            'category_id' => 'required|integer|exists:book_categories,id'
        ]);

        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Book updated!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted!');
    }
}