<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleBooksService
{
    public function searchBooks(string $search)
    {
        $response = Http::timeout(10)->get(
            'https://www.googleapis.com/books/v1/volumes',
            [
                'q' => $search,
                'key' => config('services.google_books.key'),
                'maxResults' => 20,
            ]
        );

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
}
