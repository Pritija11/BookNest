@extends('layouts.app')

@section('title', 'Edit Book | BookNest')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-12">

        <h1 class="text-3xl font-bold text-[#49372C]">
            Edit Book
        </h1>

        <p class="mt-2 text-[#766354]">
            Update the book details below.
        </p>

        <div class="bg-white rounded-xl shadow-sm p-8 mt-8">

            <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label class="block font-semibold mb-2">Book Title</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $book->title) }}"
                    required
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >
                @error('title')
                    <p class="text-red-600 text-sm mb-3">{{ $message }}</p>
                @enderror

                <label class="block font-semibold mb-2">Author</label>
                <input
                    type="text"
                    name="authors"
                    value="{{ old('authors', $book->authors) }}"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >

                <label class="block font-semibold mb-2">Description</label>
                <textarea
                    name="description"
                    rows="5"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >{{ old('description', $book->description) }}</textarea>

                <label class="block font-semibold mb-2">Publisher</label>
                <input
                    type="text"
                    name="publisher"
                    value="{{ old('publisher', $book->publisher) }}"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >

                <label class="block font-semibold mb-2">Published Date</label>
                <input
                    type="text"
                    name="published_date"
                    value="{{ old('published_date', $book->published_date) }}"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >

                <label class="block font-semibold mb-2">ISBN</label>
                <input
                    type="text"
                    name="isbn"
                    value="{{ old('isbn', $book->isbn) }}"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >

                <label class="block font-semibold mb-2">Cover Image URL</label>
                <input
                    type="url"
                    name="cover_image"
                    value="{{ old('cover_image', $book->cover_image) }}"
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-4"
                >

                <label class="block font-semibold mb-2">Genre</label>
                <select
                    name="genre_id"
                    required
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3 mb-6"
                >
                    <option value="">Select Genre</option>

                    @foreach ($genres as $genre)
                        <option
                            value="{{ $genre->id }}"
                            @selected(old('genre_id', $book->genres->first()?->id) == $genre->id)
                        >
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>

                @error('genre_id')
                    <p class="text-red-600 text-sm mb-3">{{ $message }}</p>
                @enderror

                <div class="flex gap-3">
                    <button
                        type="submit"
                        class="bg-[#49372C] text-white px-6 py-3 rounded-lg hover:bg-[#A47728] transition"
                    >
                        Update Book
                    </button>

                    <a
                        href="{{ route('admin.books.index') }}"
                        class="bg-[#F0DFAF] text-[#49372C] px-6 py-3 rounded-lg hover:opacity-80 transition"
                    >
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection