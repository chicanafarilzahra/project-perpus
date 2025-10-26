<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;

class FineController extends Controller
{
   public function index()
{
    // Ambil semua data denda
    $fines = \App\Models\Fine::with(['user', 'book'])
        ->orderBy('created_at', 'desc')
        ->get();

    // Hitung total denda siswa & guru
    $totalDendaSiswa = $fines->filter(fn($fine) => $fine->user && $fine->user->role === 'siswa')->sum('denda');
    $totalDendaGuru = $fines->filter(fn($fine) => $fine->user && $fine->user->role === 'guru')->sum('denda');
    $totalSemuaDenda = $totalDendaSiswa + $totalDendaGuru;

    // Kirim ke view
    return view('admin.fines.index', compact('fines', 'totalDendaSiswa', 'totalDendaGuru', 'totalSemuaDenda'));
}

}
