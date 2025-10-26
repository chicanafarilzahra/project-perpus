<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 📚 Tampilkan semua buku
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    // ➕ Form tambah buku
    public function create()
    {
        return view('books.create');
    }

    // 💾 Simpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:191',
            'penulis' => 'required|string|max:191',
            'tahun'   => 'required|integer',
            'stok'    => 'required|integer|min:1',
            'cover'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload cover kalau ada
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')
                         ->with('success', 'Buku berhasil ditambahkan');
    }

    // ✏️ Form edit buku
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // 🔄 Update data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:191',
            'penulis' => 'required|string|max:191',
            'tahun'   => 'required|integer',
            'stok'    => 'required|integer|min:1',
            'cover'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload cover kalau ada
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')
                         ->with('success', 'Buku berhasil diperbarui!');
    }

    // ❌ Hapus buku
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')
                         ->with('success', 'Buku berhasil dihapus!');
    }
}
