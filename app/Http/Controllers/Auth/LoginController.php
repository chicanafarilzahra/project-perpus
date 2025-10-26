<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Handle redirect after login
     */
    protected function redirectTo()
    {
        switch (Auth::user()->role) {
            case 'admin':
                return route('admin.dashboard');
            case 'guru':
                return route('guru.dashboard');
            case 'siswa':
                return route('siswa.dashboard');
            default:
                return '/';
        }
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
