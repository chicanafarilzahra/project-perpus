<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Buat middleware auth agar hanya user login bisa akses
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Redirect user sesuai role
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'guru':
                return redirect()->route('guru.dashboard');
            case 'siswa':
                return redirect()->route('siswa.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Role tidak dikenali. Hubungi admin.');
        }
    }
}
