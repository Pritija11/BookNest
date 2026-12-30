<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'genre' => ['nullable', 'integer', 'exists:genres,id'],
        ]);

        $search = $filters['search'] ?? '';
        $selectedGenre = isset($filters['genre']) ? (int) $filters['genre'] : null;

        $books = Book::query()
            ->with('genres')
            ->withAvg('reviews', 'rating')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('authors', 'like', "%{$search}%");
                });
            })
            ->when($selectedGenre !== null, function (Builder $query) use ($selectedGenre): void {
                $query->whereHas('genres', function (Builder $query) use ($selectedGenre): void {
                    $query->where('genres.id', $selectedGenre);
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $genres = Genre::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return view('home', compact('books', 'genres', 'search', 'selectedGenre'));
    }
}
