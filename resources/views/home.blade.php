
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest | Discover Your Next Read</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFFCF3] text-[#49372C]">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white border-b border-[#F0DFAF]">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="/" class="text-2xl font-bold">
                BookNest<span class="text-[#A47728]">.</span>
            </a>

            <div class="hidden md:flex items-center gap-8 font-medium">
                <a href="/" class="text-[#A47728]">Home</a>
                <a href="#featured" class="hover:text-[#A47728]">Explore Books</a>
                <a href="#genres" class="hover:text-[#A47728]">Genres</a>
                <a href="#about" class="hover:text-[#A47728]">About</a>

                <a href="{{ route('login') }}"
                    class="border border-[#A47728] px-5 py-2 rounded-lg hover:bg-[#E7EBDD] transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="bg-[#49372C] text-white px-5 py-2 rounded-lg hover:bg-[#A47728] transition">
                    Sign Up
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="menuButton"
                class="md:hidden text-2xl"
                aria-label="Toggle navigation menu"
                aria-expanded="false">
                ☰
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobileMenu" class="hidden md:hidden px-6 pb-5 space-y-4">
            <a href="/" class="block">Home</a>
            <a href="#featured" class="block">Explore Books</a>
            <a href="#genres" class="block">Genres</a>
            <a href="#about" class="block">About</a>
            <a href="{{ route('login') }}" class="block">Login</a>
            <a href="{{ route('register') }}"
                class="inline-block bg-[#49372C] text-white px-5 py-2 rounded-lg">
                Sign Up
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-16 md:py-24">
        <div class="grid md:grid-cols-2 gap-12 items-center">

            <div>

                <!-- Hero Badge -->
                <p class="inline-flex items-center gap-2 rounded-full bg-[#E7EBDD] px-4 py-2 text-xs font-semibold tracking-wide text-[#49372C] mb-5">
                    <span class="size-2 rounded-full bg-[#A47728]"></span>
                    YOUR NEXT CHAPTER STARTS HERE
                </p>

                <h1 class="text-4xl md:text-6xl font-bold leading-tight">
                    Find Books.
                    <span class="text-[#A47728]">Find Yourself.</span>
                </h1>

                <p class="text-[#766354] mt-6 text-lg leading-relaxed">
                    Explore stories, discover new authors and find your next
                    favourite book with BookNest.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#featured"
                        class="bg-[#49372C] text-white px-7 py-3 rounded-lg font-semibold hover:bg-[#A47728] transition">
                        Explore Books
                    </a>

                    <a href="#genres"
                        class="border border-[#49372C] px-7 py-3 rounded-lg font-semibold hover:bg-[#F0DFAF] transition">
                        Browse Genres
                    </a>
                </div>
            </div>

            <!-- Hero Book Illustration -->
            <div class="bg-[#F0DFAF] rounded-3xl p-8 md:p-12 text-center">
                <div class="flex justify-center gap-5 items-center">

                    <div class="bg-[#FFFCF3] shadow-lg rounded-lg p-5 w-32 h-48 rotate-[-8deg] flex flex-col justify-center border border-[#E7EBDD]">
                        <span class="text-xs text-[#A47728]">A STORY</span>
                        <span class="font-bold text-lg mt-3">Worth Reading</span>
                    </div>

                    <div class="bg-[#49372C] text-white shadow-xl rounded-lg p-5 w-36 h-52 rotate-[6deg] flex flex-col justify-center">
                        <span class="text-xs text-[#F0DFAF]">BOOKNEST</span>
                        <span class="font-bold text-xl mt-3">Discover New Worlds</span>
                    </div>

                </div>

                <p class="mt-8 font-semibold">
                    Every book has a story. Find yours.
                </p>
            </div>

        </div>
    </section>

    <!-- Genres Section -->
    <section id="genres" class="bg-[#E7EBDD] py-16">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-10">
                <p class="text-[#A47728] font-bold tracking-widest text-sm">
                    EXPLORE YOUR INTERESTS
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    Browse by Genre
                </h2>

                <p class="text-[#766354] mt-3">
                    Find something you'll love reading.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

                <div class="bg-[#FFFCF3] p-6 rounded-xl text-center shadow-sm hover:bg-[#F0DFAF] transition">
                    <h3 class="font-bold text-lg">Fiction</h3>
                </div>

                <div class="bg-[#FFFCF3] p-6 rounded-xl text-center shadow-sm hover:bg-[#F0DFAF] transition">
                    <h3 class="font-bold text-lg">Romance</h3>
                </div>

                <div class="bg-[#FFFCF3] p-6 rounded-xl text-center shadow-sm hover:bg-[#F0DFAF] transition">
                    <h3 class="font-bold text-lg">Mystery</h3>
                </div>

                <div class="bg-[#FFFCF3] p-6 rounded-xl text-center shadow-sm hover:bg-[#F0DFAF] transition">
                    <h3 class="font-bold text-lg">Fantasy</h3>
                </div>

                <div class="bg-[#FFFCF3] p-6 rounded-xl text-center shadow-sm hover:bg-[#F0DFAF] transition">
                    <h3 class="font-bold text-lg">Science Fiction</h3>
                </div>

            </div>
        </div>
    </section>

    <!-- Featured Books -->
    <section id="featured" class="max-w-7xl mx-auto px-6 py-16">

        <div class="mb-10">
            <p class="text-[#A47728] font-bold tracking-widest text-sm">
                HANDPICKED FOR READERS
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Featured Books
            </h2>

            <p class="text-[#766354] mt-3">
                A little inspiration for your next reading adventure.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            <div class="bg-white rounded-xl shadow-sm p-4 border border-[#E7EBDD]">
                <div class="bg-[#F0DFAF] h-48 rounded-lg flex items-center justify-center">
                    <span class="text-2xl font-bold">BOOK 01</span>
                </div>
                <h3 class="font-bold mt-4">Discover New Stories</h3>
                <p class="text-[#766354] text-sm mt-1">Explore the collection</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 border border-[#E7EBDD]">
                <div class="bg-[#E7EBDD] h-48 rounded-lg flex items-center justify-center">
                    <span class="text-2xl font-bold">BOOK 02</span>
                </div>
                <h3 class="font-bold mt-4">Stories to Remember</h3>
                <p class="text-[#766354] text-sm mt-1">Explore the collection</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 border border-[#E7EBDD]">
                <div class="bg-[#F0DFAF] h-48 rounded-lg flex items-center justify-center">
                    <span class="text-2xl font-bold">BOOK 03</span>
                </div>
                <h3 class="font-bold mt-4">A New Adventure</h3>
                <p class="text-[#766354] text-sm mt-1">Explore the collection</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 border border-[#E7EBDD]">
                <div class="bg-[#E7EBDD] h-48 rounded-lg flex items-center justify-center">
                    <span class="text-2xl font-bold">BOOK 04</span>
                </div>
                <h3 class="font-bold mt-4">Find Your Favourite</h3>
                <p class="text-[#766354] text-sm mt-1">Explore the collection</p>
            </div>

        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-[#F0DFAF] py-16">
        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-bold">
                A Place for Every Book Lover
            </h2>

            <p class="mt-5 leading-relaxed text-[#49372C]">
                BookNest makes discovering books simple. Explore different
                genres, read reviews from other readers and save the books
                you want to read next.
            </p>

            <a href="{{ route('register') }}"
                class="inline-block mt-8 bg-[#49372C] text-white px-7 py-3 rounded-lg font-semibold hover:bg-[#A47728] transition">
                Join BookNest
            </a>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#49372C] text-white py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <h2 class="text-2xl font-bold">
                BookNest.
            </h2>

            <p class="text-sm text-[#F0DFAF] mt-3">
                Discover books. Share stories. Find your next read.
            </p>

            <p class="text-xs text-[#E7EBDD] mt-6">
                © 2026 BookNest. All rights reserved.
            </p>

        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        menuButton.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');

            const isExpanded = !mobileMenu.classList.contains('hidden');

            menuButton.setAttribute('aria-expanded', isExpanded);
            menuButton.textContent = isExpanded ? '✕' : '☰';
        });
    </script>

</body>
</html>
