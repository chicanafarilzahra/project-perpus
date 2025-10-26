<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%'.$request->search.'%')
                  ->orWhere('penulis', 'like', '%'.$request->search.'%');
        }

        $books = $query->orderBy('judul')->get();

        // Ambil daftar buku yang sudah dipinjam guru ini
        $borrowedBooks = Loan::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->pluck('book_id')
            ->toArray();

        return view('siswa.books.index', compact('books', 'borrowedBooks'));
    }
}
