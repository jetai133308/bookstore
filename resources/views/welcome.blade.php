@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-10">
        {{-- Hero --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-indigo-600 mb-4">📚 BookStore</h1>
            <p class="text-lg text-gray-600 mb-6">Zbulo, kërko dhe menaxho librat më të mirë në një vend të vetëm!</p>
            <a href="{{ route('books.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-700 transition">
                Shfleto të gjithë librat
            </a>
        </div>

        {{-- Lista e librave --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach (\App\Models\Book::latest()->take(3)->get() as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}"
                             class="w-full h-56 object-cover">
                    @endif
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-1">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-500 mb-2">Nga: {{ $book->author }}</p>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($book->description, 100) }}</p>
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 text-sm rounded font-semibold">
                        {{ number_format($book->price, 2) }} €
                    </span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Buton Shiko më shumë --}}
        <div class="text-center mt-10">
            <a href="{{ route('books.index') }}" class="text-indigo-600 hover:underline font-medium">
                📖 Shiko më shumë libra
            </a>
        </div>
    </div>
@endsection
