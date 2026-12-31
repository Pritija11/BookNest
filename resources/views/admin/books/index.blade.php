@extends('layouts.app')

@section('title', 'Manage Books | BookNest')

    @section('content')
        <div class="max-w-7xl mx-auto px-6 py-12">

            <h1 class="text-3xl font-bold text-[#49372C]">
                Manage Books
            </h1>

            <p class="mt-2 text-[#766354]">
                Add, edit and manage books in BookNest.
            </p>
            @if (session('success'))
                <div id="success-message" class="mt-5 bg-[#E7EBDD] text-[#49372C] p-4 rounded-lg">
                    {{ session('success') }}
                </div>

                <script>
                    setTimeout(function () {
                        document.getElementById('success-message')?.remove();
                    }, 2000);
                </script>
            @endif
            <form action="{{ route('admin.books.search') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">

                <input type="text" name="search" placeholder="Search books by title or author..." required
                    class="flex-1 border border-[#F0DFAF] rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A47728]">

                <button type="submit"
                    class="bg-[#49372C] text-white px-6 py-3 rounded-lg hover:bg-[#A47728] transition">
                    Search Google Books
                </button>

            </form>

            <div class="bg-white rounded-xl shadow-sm p-6 mt-8">
                @forelse ($books as $book)
                    <div
                        class="py-4 border-b border-[#F0DFAF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <h2 class="font-semibold text-[#49372C]">
                                {{ $book->title }}
                            </h2>

                            <p class="text-sm text-[#766354] mt-1">
                                {{ $book->authors ?: 'Unknown Author' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.books.edit', $book->id) }}"
                                class="inline-block bg-[#F0DFAF] text-[#49372C] px-5 py-2 rounded-lg hover:bg-[#A47728] hover:text-white transition text-center">
                                Edit
                            </a>
                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this book?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-100 text-red-700 px-5 py-2 rounded-lg hover:bg-red-600 hover:text-white transition">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <p class="text-center py-8 text-[#766354]">
                        No books have been added yet.
                    </p>
                @endforelse

                <div class="mt-6">
                    {{ $books->links() }}
                </div>
            </div>

        </div>
    @endsection