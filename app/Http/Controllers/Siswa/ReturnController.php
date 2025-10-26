<?php
namespace App\Http\Controllers\Siswa;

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
        return view('siswa.returns.index', compact('returns'));
    }

    public function destroy($loanId) {
        $loan = Loan::findOrFail($loanId);

        // Pastikan hanya user yang bersangkutan yang bisa menghapus
        if ($loan->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk menghapus riwayat ini.');
        }

        // Hapus dari ReturnBook jika ada
        ReturnBook::where('loan_id', $loanId)->delete();

        // Hapus loan record
        $loan->delete();

        return back()->with('success', 'Riwayat pengembalian berhasil dihapus.');
    }
}
