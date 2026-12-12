@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">📖 Detajet e Librit</h4>
                    </div>
                    <div class="card-body">

                        @if($book->image)
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/' . $book->image) }}" width="150" class="rounded shadow-sm" alt="book image">
                            </div>
                        @endif

                        <h5><strong>Titulli:</strong> {{ $book->title }}</h5>
                        <p><strong>Autori:</strong> {{ $book->author }}</p>
                        <p><strong>Çmimi:</strong> {{ number_format($book->price, 2) }} €</p>
                        <p><strong>Përshkrimi:</strong></p>
                        <p>{{ $book->description }}</p>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">↩ Kthehu</a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">✏ Edito</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
