
<footer class="bg-[#49372C] text-[#FFFCF3] pt-14 pb-6">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10 pb-10">

            <!-- Brand -->
            <div>
                <h2 class="text-2xl font-bold mb-4">
                    BookNest<span class="text-[#F0DFAF]">.</span>
                </h2>

                <p class="text-[#E7EBDD] leading-relaxed text-sm max-w-xs">
                    A welcoming space for readers to discover books,
                    share reviews, and save their favourite stories.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="font-bold text-lg mb-4">Quick Links</h3>

                <div class="flex flex-col gap-3 text-sm text-[#E7EBDD]">
                    <a href="{{ route('home') }}" class="hover:text-[#F0DFAF]">
                        Home
                    </a>

                    <a href="{{ route('books.index') }}" class="hover:text-[#F0DFAF]">
                        Explore Books
                    </a>

                    <a href="{{ route('home') }}#about" class="hover:text-[#F0DFAF]">
                        About
                    </a>

                    <a href="{{ route('home') }}#why-booknest" class="hover:text-[#F0DFAF]">
                        Why BookNest
                    </a>
                </div>
            </div>

            <!-- Account -->
            <div>
                <h3 class="font-bold text-lg mb-4">Your Account</h3>

                <div class="flex flex-col gap-3 text-sm text-[#E7EBDD]">
                    <a href="{{ route('login') }}" class="hover:text-[#F0DFAF]">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="hover:text-[#F0DFAF]">
                        Create an Account
                    </a>
                </div>
            </div>

        </div>

        <div class="border-t border-[#766354] pt-6 text-center text-sm text-[#E7EBDD]">
            © {{ date('Y') }} BookNest. All rights reserved.
        </div>

    </div>

</footer>
