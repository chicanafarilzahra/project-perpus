<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
{
    $query = Book::query();

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('judul', 'like', "%{$search}%")
              ->orWhere('penulis', 'like', "%{$search}%")
              ->orWhere('tahun', 'like', "%{$search}%")
              ->orWhere('isbn', 'like', "%{$search}%");
    }

    $books = $query->orderBy('judul', 'asc')->get();

    return view('admin.books.index', compact('books'));
}

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|integer',
            'isbn' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filename = null;
        if ($request->hasFile('cover')) {
            $filename = $request->file('cover')->store('covers', 'public');
            // hasil: storage/app/public/covers/namafile.jpg
            $filename = basename($filename); // Simpan nama file saja
        }

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
            'isbn' => $request->isbn,
            'stok' => $request->stok,
            'cover' => $filename,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|integer',
            'isbn' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists('covers/' . $book->cover)) {
                Storage::disk('public')->delete('covers/' . $book->cover);
            }
            $filename = $request->file('cover')->store('covers', 'public');
            $book->cover = basename($filename);
        }

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
            'isbn' => $request->isbn,
            'stok' => $request->stok,
            'cover' => $book->cover,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->cover && Storage::disk('public')->exists('covers/' . $book->cover)) {
            Storage::disk('public')->delete('covers/' . $book->cover);
        }
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
