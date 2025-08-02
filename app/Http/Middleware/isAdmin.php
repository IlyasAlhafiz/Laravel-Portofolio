<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class isAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($role === 'admin') {
            if ($user->is_admin == 1) {
                return $next($request);
            } else {
                abort(403, 'Anda Tidak Berhak Akses Halaman Ini');
            }
        }

        if ($role === 'user') {
            if ($user->is_admin == 0) {
                return $next($request);
            } else {
                alert()->error('Error','Kamu Bukan User Biasa');
                return redirect()->route('admin.beranda.index');
            }
        }

        abort(403, 'Role tidak dikenali.');
    }
}
