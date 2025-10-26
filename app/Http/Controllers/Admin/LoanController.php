<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * 🔹 Tampilkan semua data peminjaman (dengan pencarian)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $loans = Loan::with(['user', 'book'])
            ->whereHas('user', fn($q) => $q->whereIn('role', ['siswa', 'guru']))
            ->when($search, fn($query) =>
                $query->whereHas('user', fn($q) =>
                    $q->where('name', 'like', "%{$search}%")
                )
            )
            ->latest()
            ->get();

        return view('admin.loans.index', compact('loans'));
    }

    /**
     * 🔹 Admin buat peminjaman manual (langsung aktif)
     */
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        $users = User::whereIn('role', ['siswa', 'guru'])->get();
        return view('admin.loans.create', compact('books', 'users'));
    }

    /**
     * 🔹 Simpan peminjaman baru (oleh admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $book = Book::findOrFail($request->book_id);

        if ($user->role === 'admin') {
            return back()->with('error', 'Admin tidak bisa meminjam buku.');
        }

        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku tidak mencukupi!');
        }

        Loan::create([
            'book_id' => $book->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'dipinjam', // langsung aktif karena dibuat admin
            'denda' => 0,
        ]);

        $book->decrement('stok');

        return redirect()->route('admin.loans.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    /**
     * 🔹 Setujui peminjaman siswa/guru (validasi admin)
     */
    public function approveLoan($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Peminjaman ini sudah divalidasi.');
        }

        $loan->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
        ]);

        $loan->book->decrement('stok');

        return back()->with('success', 'Peminjaman telah disetujui.');
    }

    /**
     * 🔹 Tolak peminjaman
     */
    public function rejectLoan($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        $loan->update(['status' => 'ditolak']);
        return back()->with('success', 'Peminjaman telah ditolak.');
    }

    /**
     * 🔹 Setujui pengembalian buku (validasi admin)
     */
    public function approveReturn($id)
    {
        $loan = Loan::with(['book', 'user'])->findOrFail($id);

        if ($loan->status !== 'menunggu_pengembalian') {
            return back()->with('error', 'Pengembalian ini belum diajukan atau sudah diproses.');
        }

        $tanggal_pinjam = Carbon::parse($loan->tanggal_pinjam);
        $tanggal_kembali = now();
        $selisih = $tanggal_pinjam->diffInDays($tanggal_kembali);
        $denda = 0;

        if ($loan->user->role === 'siswa' && $selisih > 7) {
            $denda = ($selisih - 7) * 5000;
        }

        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => $tanggal_kembali,
            'denda' => $denda,
        ]);

        $loan->book->increment('stok');

        if ($denda > 0) {
            Fine::create([
                'loan_id' => $loan->id,
                'user_id' => $loan->user_id,
                'amount' => $denda,
                'status' => 'belum_dibayar',
            ]);
        }

        return back()->with('success', 'Pengembalian buku disetujui dan selesai.');
    }

    /**
     * 🔹 Hapus peminjaman
     */
    public function destroy($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->delete();

        return back()->with('success', 'Peminjaman berhasil dihapus.');
    }
}
