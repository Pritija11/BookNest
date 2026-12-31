<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\GoogleBooksService;
use App\Models\Genre;
use Illuminate\Http\Request;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);

        return view('admin.books.index', compact('books'));
    }

    public function search(Request $request, GoogleBooksService $googleBooks)
    {
        $request->validate([
            'search' => 'required|string|max:255',
        ]);

        $results = $googleBooks->searchBooks($request->search);
        $genres = Genre::orderBy('name')->get();

        return view('admin.books.search', compact('results', 'genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'google_books_id' => 'required|unique:books,google_books_id',
            'title' => 'required|string|max:255',
            'authors' => 'nullable|string',
            'description' => 'nullable|string',
            'publisher' => 'nullable|string',
            'published_date' => 'nullable|string',
            'isbn' => 'nullable|string',
            'cover_image' => 'nullable|url',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book = Book::create([
            'google_books_id' => $request->google_books_id,
            'title' => $request->title,
            'authors' => $request->authors,
            'description' => $request->description,
            'publisher' => $request->publisher,
            'published_date' => $request->published_date,
            'isbn' => $request->isbn,
            'cover_image' => $request->cover_image,
        ]);

        $book->genres()->attach($request->genre_id);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book added successfully!');


    }

    public function edit(Book $book)
    {
        $genres = Genre::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'nullable|string',
            'description' => 'nullable|string',
            'publisher' => 'nullable|string',
            'published_date' => 'nullable|string',
            'isbn' => 'nullable|string',
            'cover_image' => 'nullable|url',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book->update([
            'title' => $request->title,
            'authors' => $request->authors,
            'description' => $request->description,
            'publisher' => $request->publisher,
            'published_date' => $request->published_date,
            'isbn' => $request->isbn,
            'cover_image' => $request->cover_image,
        ]);

        $book->genres()->sync([$request->genre_id]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully!');
    }
}