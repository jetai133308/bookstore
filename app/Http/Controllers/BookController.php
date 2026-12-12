<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookController extends Controller
{
    use AuthorizesRequests;

    // Shfaq lista e librave
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('books.index', compact('books'));
    }

    // Shfaq formën për të shtuar libër
    public function create()
    {
        return view('books.create');
    }

    // Ruaj librin në databazë
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        $request->user()->books()->create($validated);

        return redirect()->route('books.index')->with('success', 'Libri u shtua me sukses.');
    }

    // Shfaq një libër specifik
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Shfaq formën për të edituar një libër
    public function edit(Book $book)
    {
        $this->authorize('update', $book);

        return view('books.edit', compact('book'));
    }

    // Përditëson të dhënat e librit
    public function update(Request $request, Book $book)
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Libri u përditësua me sukses.');
    }

    // Fshin një libër
    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Libri u fshi me sukses.');
    }
}
