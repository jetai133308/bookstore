@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">📘 Shto Libër të Ri</h4>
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

                        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Titulli</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="author" class="form-label">Autori</label>
                                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="block text-sm font-medium text-gray-700">Përshkrimi</label>
                                <textarea name="description" id="description" rows="4" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Çmimi (€)</label>
                                <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Imazhi (opsional)</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('books.index') }}" class="btn btn-secondary">↩ Kthehu</a>
                                <button type="submit" class="btn btn-success">💾 Ruaj Librin</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
