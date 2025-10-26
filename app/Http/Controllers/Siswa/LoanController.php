<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * 🔹 Tampilkan daftar buku yang sedang dipinjam siswa
     */
    public function index()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.loans.index', compact('loans'));
    }

    /**
     * 🔹 Form pinjam buku
     */
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        return view('siswa.loans.create', compact('books'));
    }

    /**
     * 🔹 Proses peminjaman
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        // Cek apakah siswa sudah meminjam buku yang sama dan belum selesai
        $alreadyBorrowed = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'dipinjam'])
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Kamu sudah meminjam atau menunggu persetujuan buku ini.');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'menunggu_persetujuan', // ✅ minta validasi admin
            'denda' => 0,
        ]);

        return redirect()->route('siswa.loans.index')
            ->with('success', 'Permintaan peminjaman dikirim ke admin. Tunggu persetujuan ya!');
    }

    /**
     * 🔹 Ajukan pengembalian ke admin
     */
    public function requestReturn($id)
    {
        $loan = Loan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($loan->status !== 'disetujui') {
            return back()->with('error', 'Buku ini belum bisa diajukan untuk dikembalikan.');
        }

        $loan->update([
            'status' => 'menunggu_validasi_pengembalian',
        ]);

        return back()->with('success', 'Permintaan pengembalian dikirim ke admin.');
    }

    /**
     * 🔹 (Opsional) Siswa hapus riwayat peminjaman yang sudah selesai / ditolak
     */
    public function destroy($id)
    {
        $loan = Loan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!in_array($loan->status, ['selesai', 'ditolak'])) {
            return back()->with('error', 'Peminjaman ini belum bisa dihapus.');
        }

        $loan->delete();

        return back()->with('success', 'Data peminjaman dihapus.');
    }
}
