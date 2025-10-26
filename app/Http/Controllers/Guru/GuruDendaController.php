<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Loan;

class GuruDendaController extends Controller
{
    public function index()
    {
        $dendaList = Loan::where('user_id', Auth::id())->where('denda', '>', 0)->get();
        $totalDenda = $dendaList->sum('denda');

        return view('guru.denda.index', compact('dendaList', 'totalDenda'));
    }
}
