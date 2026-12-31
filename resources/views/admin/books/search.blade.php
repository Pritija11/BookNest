
@extends('layouts.app')

@section('title', 'Google Books Search | BookNest')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">

        <h1 class="text-3xl font-bold text-[#49372C]">
            Google Books Search Results
        </h1>

        <a href="{{ route('admin.books.index') }}"
            class="inline-block mt-4 text-[#A47728] hover:underline">
            ← Back to Manage Books
        </a>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">

            @forelse ($results['items'] ?? [] as $item)

                <div class="bg-white rounded-xl shadow-sm p-5">

                    @if (!empty($item['volumeInfo']['imageLinks']['thumbnail']))
                        <img
                            src="{{ $item['volumeInfo']['imageLinks']['thumbnail'] }}"
                            alt="Book cover"
                            class="h-48 mx-auto object-contain mb-4"
                        >
                    @else
                        <div class="h-48 bg-[#E7EBDD] rounded-lg flex items-center justify-center mb-4">
                            <span class="text-[#49372C]">No Cover Available</span>
                        </div>
                    @endif

                    <h2 class="font-bold text-lg text-[#49372C]">
                        {{ $item['volumeInfo']['title'] ?? 'Untitled' }}
                    </h2>

                    <p class="text-sm text-[#766354] mt-2">
                        {{ implode(', ', $item['volumeInfo']['authors'] ?? ['Unknown Author']) }}
                    </p>

                    <p class="text-xs text-[#766354] mt-2">
                        Google Books ID: {{ $item['id'] ?? 'N/A' }}
                    </p>

                    <p class="text-sm text-[#766354] mt-3">
                        {{ \Illuminate\Support\Str::limit($item['volumeInfo']['description'] ?? 'No description available.', 150) }}
                    </p>

                    <form action="{{ route('admin.books.store') }}" method="POST" class="mt-5">
                        @csrf

                        <input type="hidden" name="google_books_id" value="{{ $item['id'] ?? '' }}">
                        <input type="hidden" name="title" value="{{ $item['volumeInfo']['title'] ?? '' }}">
                        <input type="hidden" name="authors" value="{{ implode(', ', $item['volumeInfo']['authors'] ?? []) }}">
                        <input type="hidden" name="description" value="{{ $item['volumeInfo']['description'] ?? '' }}">
                        <input type="hidden" name="publisher" value="{{ $item['volumeInfo']['publisher'] ?? '' }}">
                        <input type="hidden" name="published_date" value="{{ $item['volumeInfo']['publishedDate'] ?? '' }}">
                        <input type="hidden" name="cover_image" value="{{ $item['volumeInfo']['imageLinks']['thumbnail'] ?? '' }}">

                        <label class="block text-sm font-semibold text-[#49372C] mb-2">
                            Select Genre
                        </label>

                        <select
                            name="genre_id"
                            class="w-full border border-[#F0DFAF] rounded-lg px-3 py-2"
                            required
                        >
                            <option value="">Choose a genre</option>

                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}">
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="w-full mt-4 bg-[#49372C] text-white py-2 rounded-lg hover:bg-[#A47728] transition"
                        >
                            Add Book to BookNest
                        </button>
                    </form>

                </div>

            @empty

                <div class="col-span-full bg-white rounded-xl shadow-sm p-10 mt-4 text-center">

                    <div class="text-5xl mb-4">📚</div>

                    <h2 class="text-2xl font-bold text-[#49372C]">
                        No Books Found
                    </h2>

                    <p class="text-[#766354] mt-3">
                        We couldn't find any books matching your search.
                    </p>

                    <p class="text-[#766354] mt-1">
                        Try searching with a different book title or author.
                    </p>

                    <a
                        href="{{ route('admin.books.index') }}"
                        class="inline-block mt-6 bg-[#49372C] text-white px-6 py-3 rounded-lg hover:bg-[#A47728] transition"
                    >
                        Search Again
                    </a>

                </div>

            @endforelse

        </div>

    </div>
@endsection
