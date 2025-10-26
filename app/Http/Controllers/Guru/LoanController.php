<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * 🔹 Tampilkan semua data peminjaman (untuk guru melihat semua peminjaman yang mereka buat)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $loans = Loan::with(['user', 'book'])
            ->where('user_id', Auth::id()) // hanya tampilkan pinjaman milik guru yang sedang login
            ->when($search, function ($query) use ($search) {
                $query->whereHas('book', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('guru.loans.index', compact('loans', 'search'));
    }

    /**
     * 🔹 Form peminjaman (opsional)
     */
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        $users = \App\Models\User::whereIn('role', ['siswa', 'guru'])->get();
        return view('guru.loans.create', compact('books', 'users'));
    }

    /**
     * 🔹 Proses peminjaman buku
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);

        // Pastikan admin tidak dapat meminjam buku
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Admin tidak dapat meminjam buku. Pilih siswa atau guru sebagai peminjam.');
        }

        $book = Book::findOrFail($request->book_id);

        // Pastikan stok masih ada
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku sudah habis!');
        }

        // Cek apakah user sudah pinjam buku yang sama dan belum dikembalikan
        $sudahPinjam = Loan::where('user_id', $request->user_id)
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Peminjam sudah meminjam buku ini dan belum mengembalikannya.');
        }

        // Tanggal pinjam otomatis hari ini
        $tanggal_pinjam = Carbon::now();
        // Tanggal kembali otomatis 7 hari dari tanggal pinjam
        $tanggal_kembali = $tanggal_pinjam->copy()->addDays(7);

        // Simpan data peminjaman (belum disetujui admin)
Loan::create([
    'user_id' => $request->user_id,
    'book_id' => $book->id,
    'tanggal_pinjam' => $tanggal_pinjam,
    'tanggal_kembali' => $tanggal_kembali,
    'status' => 'menunggu_persetujuan',
    'denda' => 0,
]);


        return redirect()->route('guru.loans.index')
    ->with('success', 'Permintaan peminjaman dikirim. Tunggu persetujuan admin.');
    }

    /**
     * 🔹 Kembalikan buku (khusus admin, bukan guru)
     */
    public function returnBook($id)
    {
        abort(403, 'Pengembalian buku hanya dapat dilakukan oleh admin.');
    }

    /**
     * 🔹 Riwayat peminjaman guru
     */
    public function history()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.loans.history', compact('loans'));
    }
}
