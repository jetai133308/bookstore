@props(['book'])

<div class="bg-white rounded-md shadow hover:shadow-md transition overflow-hidden">
    @if ($book->image)
        <img src="{{ asset('storage/' . $book->image) }}"
             class="w-full h-32 object-cover" alt="{{ $book->title }}">
    @endif

    <div class="p-3 flex flex-col h-full">
        <h5 class="text-sm font-semibold truncate mb-1">{{ $book->title }}</h5>
        <p class="text-xs text-gray-600 mb-2">{{ Str::limit($book->description, 50) }}</p>
        <p class="text-green-600 font-bold text-sm mb-3">{{ number_format($book->price, 2) }} €</p>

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
