<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
   public function handle($request, Closure $next, $role)
    {
        // Cek jika admin login dengan guard admin
        if (Auth::guard('admin')->check() && $role === 'admin') {
            return $next($request);
        }

        // Cek jika user biasa login
        if (!Auth::check()) {
            return redirect('login');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }

}
