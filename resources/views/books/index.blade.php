
@extends('layouts.app')

@section('title', 'Explore Books | BookNest')

@section('content')

    <!-- Page Heading -->
    <section class="bg-[#E7EBDD] py-14 text-center px-6">

        <span class="text-[#A47728] font-semibold text-sm tracking-widest uppercase">
            Find Your Next Read
        </span>

        <h1 class="text-3xl md:text-5xl font-bold mt-4 mb-4">
            Explore Books
        </h1>

        <p class="text-[#766354] max-w-xl mx-auto">
            Discover interesting books, explore different genres,
            and find your next favourite story.
        </p>

    </section>


    <!-- Search and Filter -->
    <section class="max-w-7xl mx-auto px-6 py-12">

        <form id="search-form"
              action="{{ route('books.index') }}"
              method="GET"
              class="bg-white rounded-xl p-6 shadow-sm">

            <div class="grid md:grid-cols-3 gap-4 items-end">

                <!-- Search -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-semibold mb-2">
                        Search Books
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by book title or author..."
                        class="w-full border border-[#E7EBDD] rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A47728]"
                    >
                </div>

                <!-- Genre Filter -->
                <div>
                    <label for="genre" class="block text-sm font-semibold mb-2">
                        Filter by Genre
                    </label>

                    <select
                        name="genre"
                        id="genre"
                        class="w-full border border-[#E7EBDD] rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#A47728]"
                    >
                        <option value="">All Genres</option>

                        @foreach ($genres as $genre)
                            <option value="{{ $genre->id }}"
                                {{ request('genre') == $genre->id ? 'selected' : '' }}>
                                {{ $genre->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-5">

                <button type="submit"
                    class="bg-[#49372C] text-white px-7 py-3 rounded-lg font-semibold hover:bg-[#A47728] transition">
                    Search Books
                </button>

                <a href="{{ route('books.index') }}"
                   class="border border-[#49372C] px-7 py-3 rounded-lg font-semibold hover:bg-[#F0DFAF] transition">
                    Clear Filters
                </a>

            </div>

        </form>


        <!-- Book Results -->
        <div class="mt-14">

            <div class="flex justify-between items-center mb-8">

                <div>
                    <h2 class="text-2xl md:text-3xl font-bold">
                        Discover Books
                    </h2>

                    <p class="text-[#766354] mt-2 text-sm">
                        Find something worth reading.
                    </p>
                </div>

                <span class="text-sm text-[#766354]" id="book-count">
                    {{ $books->total() }} books found
                </span>

            </div>

            <div id="book-results">
                @include('books.partials.book-list')
            </div>

        </div>

    </section>

@endsection


<script>
    const searchForm = document.getElementById('search-form');
    const bookResults = document.getElementById('book-results');
    const bookCount = document.getElementById('book-count');

    // Fetch books without reloading the page
    function fetchBooks(url = null) {
        const search = document.getElementById('search').value;
        const genre = document.getElementById('genre').value;

        const params = new URLSearchParams({
            search: search,
            genre: genre
        });

        const requestUrl = url || `${searchForm.action}?${params}`;

        fetch(requestUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            bookResults.innerHTML = data.html;
            bookCount.textContent = `${data.count} books found`;
        })
        .catch(error => {
            console.error('Error fetching books:', error);
        });
    }

    // Handle search form submission
    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        fetchBooks();
    });

    // Filter automatically when genre changes
    document.getElementById('genre').addEventListener('change', function () {
        fetchBooks();
    });

    // Handle pagination without reloading
    bookResults.addEventListener('click', function (event) {
        const link = event.target.closest('.pagination a');

        if (link) {
            event.preventDefault();
            fetchBooks(link.href);
        }
    });
</script>
