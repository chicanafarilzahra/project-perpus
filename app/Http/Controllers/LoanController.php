<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    // ========================= SISWA ========================= //
    public function index()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->where('status', Loan::STATUS_DIPINJAM)
            ->with('book')
            ->get();

        return view('siswa.loans.index', compact('loans'));
    }

    public function returns()
    {
        $returns = Loan::where('user_id', Auth::id())
            ->where('status', Loan::STATUS_DIKEMBALIKAN)
            ->with('book')
            ->get();

        return view('siswa.returns.index', compact('returns'));
    }

    public function denda()
    {
        $dendaList = Loan::where('user_id', Auth::id())
            ->where('denda', '>', 0)
            ->with('book')
            ->get();

        $totalDenda = $dendaList->sum('denda');

        return view('siswa.denda.index', compact('dendaList', 'totalDenda'));
    }

    // ========================= GURU ========================= //
    public function guruLoanHistory()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->where('status', Loan::STATUS_DIPINJAM)
            ->with('book')
            ->get();

        return view('guru.loans.index', compact('loans'));
    }

    public function guruReturns()
    {
        $returns = Loan::where('user_id', Auth::id())
            ->where('status', Loan::STATUS_DIKEMBALIKAN)
            ->with('book')
            ->get();

        return view('guru.returns.index', compact('returns'));
    }

    public function guruDenda()
    {
        $dendaList = Loan::where('user_id', Auth::id())
            ->where('denda', '>', 0)
            ->with('book')
            ->get();

        $totalDenda = $dendaList->sum('denda');

        return view('guru.denda.index', compact('dendaList', 'totalDenda'));
    }
}
