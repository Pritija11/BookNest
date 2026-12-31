
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    @forelse ($books as $book)

        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">

            <div class="h-56 bg-[#E7EBDD] rounded-lg overflow-hidden flex items-center justify-center">

                @if ($book->cover_image)
                    <img
                        src="{{ $book->cover_image }}"
                        alt="{{ $book->title }} book cover"
                        class="h-full w-full object-contain"
                    >
                @else
                    <div class="bg-[#49372C] text-[#FFFCF3] w-32 h-44 rounded-sm shadow-lg flex items-center justify-center text-center p-3">
                        <span class="font-bold text-lg">
                            {{ $book->title }}
                        </span>
                    </div>
                @endif

            </div>

            <h3 class="font-bold mt-4 line-clamp-2">
                {{ $book->title }}
            </h3>

            <p class="text-sm text-[#766354] mt-2">
                {{ $book->authors ?: 'Unknown Author' }}
            </p>

            <div class="flex flex-wrap gap-2 mt-4">
                @forelse ($book->genres as $genre)
                    <span class="text-xs bg-[#F0DFAF] px-3 py-1 rounded-full">
                        {{ $genre->name }}
                    </span>
                @empty
                    <span class="text-xs text-[#766354]">
                        No genre assigned
                    </span>
                @endforelse
            </div>

        </div>

    @empty

        <div class="col-span-full text-center py-16">
            <div class="text-5xl mb-4">📚</div>

            <h3 class="text-xl font-bold mb-3">
                No Books Found
            </h3>

            <p class="text-[#766354]">
                Try another book title, author or genre.
            </p>
        </div>

    @endforelse

</div>

<div class="mt-12">
    {{ $books->links() }}
</div>
