<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\ReturnBook;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function store($loanId) {
        $loan = Loan::findOrFail($loanId);

        $denda = $loan->calculateFine();

        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'denda' => $denda,
        ]);

        ReturnBook::create([
            'loan_id' => $loan->id,
            'book_id' => $loan->book_id,
            'user_id' => Auth::id(),
        ]);

        $loan->book->increment('stock');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }

    public function index() {
        $returns = ReturnBook::where('user_id', Auth::id())->get();
        return view('guru.peminjaman.returned', compact('returns'));
    }
}
