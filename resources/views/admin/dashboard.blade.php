@extends('layouts.app')

@section('title', 'Admin Dashboard | BookNest')

    @section('content')
        <div class="max-w-7xl mx-auto px-6 py-12">

            <h1 class="text-3xl font-bold text-[#49372C]">
                Admin Dashboard
            </h1>

            <p class="mt-3 text-[#766354]">
                Welcome to the BookNest administration panel.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">

                <a href="{{ route('admin.books.index') }}"
                    class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition">
                    <h2 class="text-xl font-bold text-[#49372C]">
                        Manage Books
                    </h2>
                    <p class="text-sm text-[#766354] mt-2">
                        Add, edit and delete books.
                    </p>
                    <span class="inline-block mt-4 text-[#A47728] font-semibold">
                        View Books →
                    </span>
                </a>

                <a href="{{ route('admin.genres.index') }}"
                    class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition">

                    <h2 class="text-xl font-bold text-[#49372C]">
                        Manage Genres
                    </h2>

                    <p class="text-sm text-[#766354] mt-2">
                        Add and manage book genres.
                    </p>

                    <span class="inline-block mt-4 text-[#A47728] font-semibold">
                        View Genres →
                    </span>

                </a>

            </div>

        </div>
    @endsection