<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected function redirectTo()
    {
        if (Auth::user()->is_admin == 1) {
            return route('admin.beranda.index'); 
        }else {
            return url('user/beranda');
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->is_admin) {
            Alert::success('Selamat Datang Admin', 'Anda berhasil login sebagai admin');
        } else {
            Alert::success('Selamat Datang', 'Login berhasil');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        Alert::success('Logout Berhasil', 'Anda telah keluar dari sistem');

        return redirect('/login');
    }
}
