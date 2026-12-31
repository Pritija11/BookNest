
@extends('layouts.app')

@section('title', 'BookNest | Find Your Next Read')

@section('content')

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20 md:py-28">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block bg-[#F0DFAF] text-[#49372C] px-4 py-2 rounded-full text-xs font-semibold tracking-wide mb-6">
                    YOUR NEXT CHAPTER STARTS HERE
                </span>

                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                    Find Books.
                    <span class="text-[#A47728]">Find Yourself.</span>
                </h1>

                <p class="text-[#766354] text-lg leading-relaxed mb-8 max-w-lg">
                    Discover interesting books, explore different genres,
                    and share your thoughts with a community of book lovers.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                       class="bg-[#49372C] text-white px-7 py-3 rounded-lg font-semibold hover:bg-[#A47728] transition">
                        Get Started
                    </a>

                    <a href="#about"
                       class="border border-[#49372C] px-7 py-3 rounded-lg font-semibold hover:bg-[#F0DFAF] transition">
                        Discover BookNest
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                <div class="relative bg-[#F0DFAF] rounded-3xl p-10 md:p-14 w-full max-w-md text-center">
                    <div class="text-7xl mb-5">📚</div>
                    <h2 class="text-2xl font-bold mb-3">A World of Stories</h2>
                    <p class="text-[#766354]">
                        Every book has a story. Find the ones waiting for you.
                    </p>

                    <div class="absolute -top-5 -right-3 bg-[#E7EBDD] rounded-xl px-4 py-3 shadow-sm text-sm font-semibold">
                        Read. Explore. Share.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About BookNest -->
    <section id="about" class="bg-[#E7EBDD] py-20">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <span class="text-[#A47728] font-semibold text-sm tracking-widest uppercase">
                About BookNest
            </span>

            <h2 class="text-3xl md:text-4xl font-bold mt-4 mb-6">
                A Place for Every Book Lover
            </h2>

            <p class="text-[#766354] leading-relaxed text-lg">
                BookNest is a place where readers can discover books,
                explore different genres, read reviews, and save their
                favourite titles. Whether you are searching for your next
                great read or looking for recommendations, BookNest makes
                exploring books simple and enjoyable.
            </p>
        </div>
    </section>

    <!-- Featured Books -->
    <section id="featured" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <span class="text-[#A47728] font-semibold text-sm tracking-widest uppercase">
                    Handpicked Reads
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-3 mb-4">
                    Featured Books
                </h2>

                <p class="text-[#766354] max-w-xl mx-auto">
                    Explore a few popular reads and find inspiration
                    for your next reading adventure.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Book 1 -->
                <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                    <div class="h-56 bg-[#E7EBDD] rounded-lg flex items-center justify-center p-5">
                        <div class="bg-[#49372C] text-[#FFFCF3] w-32 h-44 rounded-sm shadow-lg flex flex-col justify-center items-center text-center p-3">
                            <span class="text-xs tracking-widest mb-3">A CLASSIC</span>
                            <span class="text-xl font-bold">Pride and Prejudice</span>
                            <span class="text-xs mt-3">Jane Austen</span>
                        </div>
                    </div>

                    <h3 class="font-bold mt-4 text-base">Pride and Prejudice</h3>
                    <p class="text-sm text-[#766354] mt-1">Jane Austen</p>
                    <span class="inline-block mt-3 text-xs bg-[#F0DFAF] px-3 py-1 rounded-full">
                        Romance
                    </span>
                </div>

                <!-- Book 2 -->
                <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                    <div class="h-56 bg-[#F0DFAF] rounded-lg flex items-center justify-center p-5">
                        <div class="bg-[#A47728] text-white w-32 h-44 rounded-sm shadow-lg flex flex-col justify-center items-center text-center p-3">
                            <span class="text-xs tracking-widest mb-3">A NOVEL</span>
                            <span class="text-xl font-bold">The Alchemist</span>
                            <span class="text-xs mt-3">Paulo Coelho</span>
                        </div>
                    </div>

                    <h3 class="font-bold mt-4 text-base">The Alchemist</h3>
                    <p class="text-sm text-[#766354] mt-1">Paulo Coelho</p>
                    <span class="inline-block mt-3 text-xs bg-[#E7EBDD] px-3 py-1 rounded-full">
                        Fiction
                    </span>
                </div>

                <!-- Book 3 -->
                <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                    <div class="h-56 bg-[#E7EBDD] rounded-lg flex items-center justify-center p-5">
                        <div class="bg-[#766354] text-white w-32 h-44 rounded-sm shadow-lg flex flex-col justify-center items-center text-center p-3">
                            <span class="text-xs tracking-widest mb-3">A NOVEL</span>
                            <span class="text-xl font-bold">1984</span>
                            <span class="text-xs mt-3">George Orwell</span>
                        </div>
                    </div>

                    <h3 class="font-bold mt-4 text-base">1984</h3>
                    <p class="text-sm text-[#766354] mt-1">George Orwell</p>
                    <span class="inline-block mt-3 text-xs bg-[#F0DFAF] px-3 py-1 rounded-full">
                        Dystopian
                    </span>
                </div>

                <!-- Book 4 -->
                <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                    <div class="h-56 bg-[#F0DFAF] rounded-lg flex items-center justify-center p-5">
                        <div class="bg-[#E7EBDD] text-[#49372C] w-32 h-44 rounded-sm shadow-lg flex flex-col justify-center items-center text-center p-3">
                            <span class="text-xs tracking-widest mb-3">A CLASSIC</span>
                            <span class="text-xl font-bold">Little Women</span>
                            <span class="text-xs mt-3">Louisa May Alcott</span>
                        </div>
                    </div>

                    <h3 class="font-bold mt-4 text-base">Little Women</h3>
                    <p class="text-sm text-[#766354] mt-1">Louisa May Alcott</p>
                    <span class="inline-block mt-3 text-xs bg-[#E7EBDD] px-3 py-1 rounded-full">
                        Classic
                    </span>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('books.index') }}"
                   class="inline-block bg-[#49372C] text-white px-8 py-3 rounded-lg font-semibold hover:bg-[#A47728] transition">
                    Explore All Books →
                </a>
            </div>
        </div>
    </section>

    <!-- Why BookNest -->
    <section id="why-booknest" class="bg-[#F0DFAF] py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <span class="text-[#A47728] font-semibold text-sm tracking-widest uppercase">
                    Why Choose Us
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-3">
                    Why BookNest?
                </h2>

                <p class="text-[#766354] mt-4 max-w-xl mx-auto">
                    More than just finding books, BookNest makes reading
                    a more connected and enjoyable experience.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-full bg-[#E7EBDD] flex items-center justify-center text-2xl mb-5">
                        📖
                    </div>
                    <h3 class="text-xl font-bold mb-3">Discover New Books</h3>
                    <p class="text-[#766354] leading-relaxed">
                        Explore different genres and discover books
                        that match your interests.
                    </p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-full bg-[#F0DFAF] flex items-center justify-center text-2xl mb-5">
                        ⭐
                    </div>
                    <h3 class="text-xl font-bold mb-3">Read & Share Reviews</h3>
                    <p class="text-[#766354] leading-relaxed">
                        Read other readers' opinions and share
                        your own thoughts about books.
                    </p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-full bg-[#E7EBDD] flex items-center justify-center text-2xl mb-5">
                        ❤️
                    </div>
                    <h3 class="text-xl font-bold mb-3">Save Your Favourites</h3>
                    <p class="text-[#766354] leading-relaxed">
                        Keep track of the books you love by saving
                        them to your favourites.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 px-6">
        <div class="max-w-6xl mx-auto bg-[#49372C] rounded-2xl px-8 py-14 md:py-16 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-[#FFFCF3] mb-5">
                Ready to Find Your Next Read?
            </h2>

            <p class="text-[#F0DFAF] max-w-xl mx-auto mb-8 leading-relaxed">
                Start exploring books, discover new favourites,
                and become part of the BookNest reading community.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('books.index') }}"
                   class="bg-[#F0DFAF] text-[#49372C] px-7 py-3 rounded-lg font-semibold hover:bg-[#FFFCF3] transition">
                    Explore Books
                </a>

                <a href="{{ route('register') }}"
                   class="border border-[#FFFCF3] text-[#FFFCF3] px-7 py-3 rounded-lg font-semibold hover:bg-[#766354] transition">
                    Join BookNest
                </a>
            </div>
        </div>
    </section>

@endsection
