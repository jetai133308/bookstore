<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Laravel Vite --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta name="description" content="Menaxho dhe shfleto libra me lehtësi në BookStore.">
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<nav x-data="{ open: false, userMenu: false }" class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" alt="Logo" class="h-6 w-6 object-contain">
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">BookStore</a>
            </div>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('books.index') }}" class="text-gray-700 hover:text-indigo-600">📚 Librat</a>
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-indigo-600">🏠 Home</a>
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-indigo-600 focus:outline-none">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06 0L10 10.939l3.71-3.73a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-40 bg-white shadow rounded py-1 z-10">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Dil</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Hyr</a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-indigo-600">Regjistrohu</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-700 focus:outline-none">
                    <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="md:hidden px-4 pt-2 pb-4 space-y-1 bg-gray-100">
        <a href="{{ route('books.index') }}" class="block text-gray-700 hover:text-indigo-600">📚 Librat</a>
        <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">🏠 Home</a>
        @auth
            <a href="{{ route('dashboard') }}" class="block text-gray-700 hover:text-indigo-600">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full text-left text-red-600 hover:text-red-700">Dil</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-gray-700 hover:text-indigo-600">Hyr</a>
            <a href="{{ route('register') }}" class="block text-gray-700 hover:text-indigo-600">Regjistrohu</a>
        @endauth
    </div>
</nav>

<!-- Content -->
<main class="max-w-7xl mx-auto px-4 py-6">
    @yield('content')
</main>

<!-- Footer (opsional) -->
@include('footer')

</body>
</html>
