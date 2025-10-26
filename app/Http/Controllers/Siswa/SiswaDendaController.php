<?php

// app/Http/Controllers/Siswa/SiswaDendaController.php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class SiswaDendaController extends Controller
{
    public function index()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->with('book')
            ->get();

        // Calculate real-time fines for all active loans
        foreach ($loans as $loan) {
            $fine = $loan->calculateFine();
            $loan->current_fine = $fine; // Add current fine to loan object for display
        }

        // Filter loans that have fines > 0
        $loansWithFines = $loans->filter(function($loan) {
            return $loan->current_fine > 0;
        });

        $totalDenda = $loansWithFines->sum('current_fine');

        return view('siswa.denda.index', compact('loansWithFines', 'totalDenda'));
    }
}
