<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    
    protected $redirectTo = '/';

    public function __construct()
    {
       
        $this->middleware('guest')->except('logout');
    }

    /**
     * GANTI field login default dari 'email' jadi 'username'
     * → ini yang dipakai Auth::attempt()
     */
    public function username()
    {
        return 'username';
    }

    /**
     * Dipanggil setelah user berhasil login.
     * Arahkan sesuai role.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'siswa') {
            // route dashboard siswa / user
            return redirect()->route('siswa.dashboard');
        }

        // fallback kalau role aneh
        return redirect()->route('home');
    }
}
