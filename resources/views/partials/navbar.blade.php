
<nav class="sticky top-0 z-50 bg-[#FFFCF3] border-b border-[#F0DFAF]">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-2xl font-bold text-[#49372C]">
            BookNest<span class="text-[#A47728]">.</span>
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#A47728]">
                Home
            </a>

            <a href="{{ route('books.index') }}" class="hover:text-[#A47728]">
                Explore Books
            </a>

            <a href="{{ route('home') }}#about" class="hover:text-[#A47728]">
                About
            </a>

            <a href="{{ route('home') }}#why-booknest" class="hover:text-[#A47728]">
                Why BookNest
            </a>
        </div>

        <!-- Account Links -->
        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="px-5 py-2 rounded-lg border border-[#49372C] hover:bg-[#F0DFAF] transition">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="px-5 py-2 rounded-lg bg-[#49372C] text-white hover:bg-[#A47728] transition">
                Sign Up
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <button id="menu-button"
                class="md:hidden text-2xl"
                aria-label="Toggle navigation">
            ☰
        </button>

    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="hidden md:hidden px-6 pb-5">
        <div class="flex flex-col gap-4 text-sm font-medium">

            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('books.index') }}">Explore Books</a>
            <a href="{{ route('home') }}#about">About</a>
            <a href="{{ route('home') }}#why-booknest">Why BookNest</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Sign Up</a>

        </div>
    </div>
</nav>

<script>
    const menuButton = document.getElementById('menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    menuButton.addEventListener('click', function () {
        mobileMenu.classList.toggle('hidden');
    });

    mobileMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            mobileMenu.classList.add('hidden');
        });
    });
</script>
