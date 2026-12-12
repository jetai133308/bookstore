@props(['title' => 'Book Manager'])
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta name="description" content="Menaxho dhe shfleto libra me lehtësi në BookStore.">
</head>
<body class="bg-gray-50 text-gray-800">

<nav x-data="{ open: false }" class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-2">
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">BookStore</a>
            </div>

            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('books.index') }}" class="text-gray-700 hover:text-indigo-600">📚 Librat</a>
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-indigo-600">🏠 Home</a>
                @auth
                    <div class="relative" x-data="{ userMenu: false }">
                        <button @click="userMenu = !userMenu" class="text-gray-700 hover:text-indigo-600 focus:outline-none">
                            {{ Auth::user()->name }} ▾
                        </button>
                        <div x-show="userMenu" @click.away="userMenu = false" class="absolute right-0 mt-2 w-40 bg-white shadow rounded py-1 z-10">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profili</a>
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

            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-700 focus:outline-none text-2xl">☰</button>
            </div>
        </div>
    </div>

    <div x-show="open" class="md:hidden px-4 pt-2 pb-4 space-y-1 bg-gray-100">
        <a href="{{ route('books.index') }}" class="block text-gray-700 hover:text-indigo-600">📚 Librat</a>
        <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">🏠 Home</a>
        @auth
            <a href="{{ route('dashboard') }}" class="block text-gray-700 hover:text-indigo-600">Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="block text-gray-700 hover:text-indigo-600">Profili</a>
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

<main class="max-w-7xl mx-auto px-4 py-6">
    @isset($header)
        <div class="mb-6">{{ $header }}</div>
    @endisset

    {{ $slot }}
</main>

@include('footer')

</body>
</html>
