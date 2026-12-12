@extends('layouts.app')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">📚 Lista e Librave</h2>
        <a href="{{ route('books.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            ➕ Shto Libër
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">

            @foreach ($books as $book)
                <div class="bg-white rounded-md shadow hover:shadow-md transition overflow-hidden">

                    @if($book->image)
                        <img
                            src="{{ asset('storage/' . $book->image) }}"
                            class="w-full h-32 object-cover"
                            alt="{{ $book->title }}">
                    @endif

                    <div class="p-3 flex flex-col h-full">
                        <h5 class="text-sm font-semibold truncate mb-1">
                            {{ $book->title }}
                        </h5>

                        <p class="text-xs text-gray-600 mb-2">
                            {{ Str::limit($book->description, 50) }}
                        </p>

                        <p class="text-green-600 font-bold text-sm mb-3">
                            {{ number_format($book->price, 2) }} €
                        </p>

                        <div class="mt-auto flex justify-between text-xs text-indigo-600">
                            <a href="{{ route('books.show', $book) }}">Shiko</a>

                            @can('update', $book)
                                <a href="{{ route('books.edit', $book) }}">Edito</a>
                            @endcan

                            @can('delete', $book)
                                <form action="{{ route('books.destroy', $book) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Fshi</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="mt-6">
            {{ $books->links() }}
        </div>
    @else
        <div class="mt-4 p-3 rounded bg-blue-100 text-blue-800">
            Nuk ka libra për të shfaqur.
        </div>
    @endif

@endsection
