<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // ============================
    // 1. MENAMPILKAN DATA
    // ============================
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    // ============================
    // 2. FORM CREATE
    // ============================
    public function create()
    {
        return view('books.create');
    }

    // ============================
    // 3. MENYIMPAN DATA
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'description' => 'nullable',
            'image' => 'required|image|max:2048',
            'borrowed_at' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:borrowed_at',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'image' => $imageName,
            'borrowed_at' => $request->borrowed_at,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('books.index')
                         ->with('success', 'buku berhasil di tambahkan.');
    }

    // ============================
    // 4. TAMPIL DETAIL
    // ============================
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // ============================
    // 5. FORM EDIT
    // ============================
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // ============================
    // 6. UPDATE DATA
    // ============================
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'description' => 'nullable',
            'borrowed_at' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:borrowed_at',
        ]);

        $data = $request->only(['title', 'author', 'description', 'borrowed_at', 'due_date']);

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            $request->validate(['image' => 'image|max:2048']);

            // Hapus gambar lama
            if ($book->image && file_exists(public_path('images/'.$book->image))) {
                unlink(public_path('images/'.$book->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $book->update($data);

        return redirect()->route('books.index')
                         ->with('success', 'buku berhasil di update.');
    }

    // ============================
    // 7. HAPUS DATA
    // ============================
    public function destroy(Book $book)
    {
        // Hapus gambar lama
        if ($book->image && file_exists(public_path('images/'.$book->image))) {
            unlink(public_path('images/'.$book->image));
        }

        $book->delete();

        return redirect()->route('books.index')
                         ->with('success', 'buku berhasil di hapus.');
    }
}
