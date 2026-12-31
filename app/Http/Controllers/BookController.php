<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('genres');

        // Search books by title or author
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('authors', 'like', "%{$search}%");
            });
        }

        // Filter books by genre
        if ($request->filled('genre')) {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre);
            });
        }

        $books = $query->latest()->paginate(12)->withQueryString();

        $genres = Genre::orderBy('name')->get();

        // Return only book list for AJAX requests
                if ($request->ajax()) {
            return response()->json([
                'html' => view('books.partials.book-list', compact('books'))->render(),
                'count' => $books->total(),
            ]);
        }

        return view('books.index', compact('books', 'genres'));
    }
}
