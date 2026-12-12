@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">👋 Mirë se vini, {{ Auth::user()->name }}!</h2>

                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="card text-white bg-primary h-100 shadow-sm">
                                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                        <h1 class="display-4 fw-bold">{{ \App\Models\Book::count() }}</h1>
                                        <p class="mb-0">Librat total</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <a href="{{ route('books.index') }}" class="text-decoration-none">
                                    <div class="card bg-light h-100 shadow-sm text-center">
                                        <div class="card-body">
                                            <h5 class="card-title">📚 Shiko Librat</h5>
                                            <p class="card-text text-muted">Shfaq të gjithë librat e regjistruar</p>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="{{ route('books.create') }}" class="text-decoration-none">
                                    <div class="card bg-success text-white h-100 shadow-sm text-center">
                                        <div class="card-body">
                                            <h5 class="card-title">➕ Shto Libër</h5>
                                            <p class="card-text">Krijo një libër të ri në sistem</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
