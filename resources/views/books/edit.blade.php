@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">✏ Edito Librin</h4>
                    </div>
                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Gabime:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Titulli</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Autori</label>
                                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Përshkrimi</label>
                                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $book->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Çmimi (€)</label>
                                <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $book->price) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ndrysho Imazhin (opsional)</label>
                                <input type="file" name="image" class="form-control">
                                @if($book->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $book->image) }}" width="100" class="rounded shadow-sm" alt="book image">
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('books.index') }}" class="btn btn-secondary">↩ Kthehu</a>
                                <button type="submit" class="btn btn-warning">💾 Përditëso Librin</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
