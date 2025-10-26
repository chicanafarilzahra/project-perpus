<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class LoanHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'siswa' || $user->role == 'guru') {
            // Siswa & guru hanya lihat riwayat dirinya sendiri
            $loans = Loan::with('book', 'user')
                        ->where('user_id', $user->id)
                        ->orderBy('tanggal_pinjam', 'desc')
                        ->get();
        } elseif ($user->role == 'admin') {
            // Admin lihat semua peminjaman
            $loans = Loan::with(['book','user'])
                        ->orderBy('tanggal_pinjam', 'desc')
                        ->get();
        } else {
            abort(403);
        }

        // Pilih view berdasarkan role
        if ($user->role == 'siswa') {
            return view('siswa.riwayat', compact('loans'));
        } elseif ($user->role == 'guru') {
            return view('guru.riwayat', compact('loans'));
        } else {
            return view('admin.riwayat', compact('loans'));
        }
    }
}
