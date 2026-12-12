<x-layout title="Dashboard">
    <x-slot:header>
        <h2 class="text-2xl font-bold">👋 Mirë se vini, {{ Auth::user()->name }}!</h2>
    </x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-indigo-600 text-white rounded-md shadow p-6 text-center">
            <p class="text-4xl font-bold">{{ $books->total() }}</p>
            <p>Librat e mi</p>
        </div>
        <a href="{{ route('books.index') }}" class="bg-white rounded-md shadow p-6 text-center hover:shadow-md">
            <p class="font-semibold">📚 Shiko të gjithë librat</p>
        </a>
        <a href="{{ route('books.create') }}" class="bg-green-600 text-white rounded-md shadow p-6 text-center hover:bg-green-700">
            <p class="font-semibold">➕ Shto Libër</p>
        </a>
    </div>

    <h3 class="text-lg font-semibold mb-4">Librat që kam shtuar unë</h3>

    @if ($books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach ($books as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>

        <div class="mt-6">{{ $books->links() }}</div>
    @else
        <div class="p-3 rounded bg-blue-100 text-blue-800">
            Nuk ke shtuar ende asnjë libër.
        </div>
    @endif
</x-layout>
