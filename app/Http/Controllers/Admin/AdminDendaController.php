<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class AdminDendaController extends Controller
{
    public function index()
    {
        // Ambil semua data peminjaman dengan relasi user & book
        $loans = Loan::with(['user', 'book'])->get();

        // Filter hanya peminjaman yang punya denda (baik dari database atau hasil hitungan)
        $dendas = $loans->filter(function ($loan) {
            $fine = method_exists($loan, 'calculateFine') ? $loan->calculateFine() : 0;
            return ($loan->denda > 0 || $fine > 0);
        });

        // Total semua denda
        $totalDenda = $dendas->sum(function ($loan) {
            $fine = method_exists($loan, 'calculateFine') ? $loan->calculateFine() : 0;
            return max($loan->denda, $fine);
        });

        // Total denda siswa
        $totalDendaSiswa = $dendas->filter(fn($loan) => $loan->user && $loan->user->role === 'siswa')
            ->sum(fn($loan) => max($loan->denda, method_exists($loan, 'calculateFine') ? $loan->calculateFine() : 0));

        // Total denda guru
        $totalDendaGuru = $dendas->filter(fn($loan) => $loan->user && $loan->user->role === 'guru')
            ->sum(fn($loan) => max($loan->denda, method_exists($loan, 'calculateFine') ? $loan->calculateFine() : 0));

        return view('admin.denda.index', compact('dendas', 'totalDenda', 'totalDendaSiswa', 'totalDendaGuru'));
    }
}
