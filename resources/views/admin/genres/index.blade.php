@extends('layouts.app')

@section('title', 'Manage Genres | BookNest')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">

        <h1 class="text-3xl font-bold text-[#49372C]">
            Manage Genres
        </h1>

        <p class="mt-2 text-[#766354]">
            Add and manage book genres in BookNest.
        </p>

        @if (session('success'))
            <div class="mt-5 bg-[#E7EBDD] text-[#49372C] p-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm p-6 mt-8">
            <h2 class="text-xl font-bold text-[#49372C] mb-5">
                Add New Genre
            </h2>

            <form action="{{ route('admin.genres.store') }}" method="POST">
                @csrf

                <label class="block text-sm font-semibold mb-2">
                    Genre Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Fantasy"
                    required
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3"
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                <label class="block text-sm font-semibold mt-5 mb-2">
                    Description (Optional)
                </label>

                <textarea
                    name="description"
                    rows="3"
                    placeholder="Describe this genre..."
                    class="w-full border border-[#F0DFAF] rounded-lg px-4 py-3"
                >{{ old('description') }}</textarea>

                <button
                    type="submit"
                    class="mt-5 bg-[#49372C] text-white px-6 py-3 rounded-lg hover:bg-[#A47728] transition"
                >
                    Add Genre
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 mt-8">
            <h2 class="text-xl font-bold text-[#49372C] mb-4">
                Existing Genres
            </h2>

            @forelse ($genres as $genre)
                <div class="py-4 border-b border-[#F0DFAF]">
                    <h3 class="font-semibold text-[#49372C]">
                        {{ $genre->name }}
                    </h3>

                    <p class="text-sm text-[#766354] mt-1">
                        {{ $genre->description ?: 'No description available.' }}
                    </p>
                </div>
            @empty
                <p class="text-[#766354] py-6 text-center">
                    No genres added yet.
                </p>
            @endforelse
        </div>

    </div>
@endsection