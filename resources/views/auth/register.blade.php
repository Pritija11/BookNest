
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BookNest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFFCF3] flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">

        <h1 class="text-3xl font-bold text-center text-[#49372C]">
            BookNest
        </h1>

        <p class="text-center text-gray-500 mt-2 mb-8">
            Create your account and discover new books.
        </p>

        @if(session('success'))
            <p data-success-message role="status" class="text-green-600 text-center mb-4">
                {{ session('success') }}
            </p>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-[#49372C] font-medium mb-2">
                    Full Name
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="Enter your name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#C69B45]">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-[#49372C] font-medium mb-2">
                    Email Address
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="Enter your email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#C69B45]">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-[#49372C] font-medium mb-2">
                    Password
                </label>
                <div class="relative">
                    <input type="password" name="password"
                        placeholder="Create a password"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#C69B45]">
                    <button type="button" data-password-toggle aria-label="Show password" aria-pressed="false"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#49372C] focus:outline-none focus:ring-2 focus:ring-[#C69B45] rounded">
                        <svg data-eye-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12 18.25 18.25 12 18.25 2.25 12 2.25 12Z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <svg data-eye-off-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 hidden" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.58a2 2 0 0 0 2.83 2.83" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17.2 17.2 0 0 1-3.15 3.93M6.23 6.23C3.61 7.83 2.25 12 2.25 12s3.5 7 9.75 7c1.08 0 2.1-.2 3.03-.55" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-[#49372C] font-medium mb-2">
                    Confirm Password
                </label>
                <div class="relative">
                    <input type="password" name="password_confirmation"
                        placeholder="Confirm your password"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#C69B45]">
                    <button type="button" data-password-toggle aria-label="Show password" aria-pressed="false"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#49372C] focus:outline-none focus:ring-2 focus:ring-[#C69B45] rounded">
                        <svg data-eye-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12 18.25 18.25 12 18.25 2.25 12 2.25 12Z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <svg data-eye-off-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 hidden" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.58a2 2 0 0 0 2.83 2.83" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17.2 17.2 0 0 1-3.15 3.93M6.23 6.23C3.61 7.83 2.25 12 2.25 12s3.5 7 9.75 7c1.08 0 2.1-.2 3.03-.55" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-[#C69B45] text-[#49372C] font-bold py-3 rounded-lg hover:bg-[#F0DFAF] transition">
                Create Account
            </button>

        </form>

        <p class="text-center text-gray-600 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#A47728] font-semibold hover:underline">
                Login
            </a>
        </p>

    </div>

</body>
</html>
