<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $availableBooks = Book::where('stok', '>', 0)->count();
        $activeLoans = Loan::where('status', 'dipinjam')->count();
        $totalLoans = Loan::count();

        $latestBooks = Book::latest()->take(5)->get();

        return view('siswa.dashboard', compact(
            'totalBooks',
            'availableBooks',
            'activeLoans',
            'totalLoans',
            'latestBooks'
        ));
    }
}
