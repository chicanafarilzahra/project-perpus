<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks  = Book::count();
        $totalUsers  = User::count();
        $totalLoans  = Loan::count();
        $totalFines  = Loan::sum('denda');
        $activeLoans = Loan::where('status', 'dipinjam')->count();
        $overdueLoans = Loan::where('status', 'dipinjam')
                            ->where('batas_pengembalian', '<', Carbon::now())
                            ->count();

        $loanStatuses = Loan::selectRaw('status, count(*) as count')
                            ->groupBy('status')
                            ->get()
                            ->pluck('count', 'status')
                            ->toArray();

        $latestUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalLoans',
            'totalFines',
            'activeLoans',
            'overdueLoans',
            'loanStatuses',
            'latestUsers'
        ));
    }
}
