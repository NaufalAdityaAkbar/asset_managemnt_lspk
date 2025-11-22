<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect based on role
            /** @var User $user */
            $user = Auth::user();
            if ($user->hasRole('superadmin')) {
                return redirect()->route('superadmin.dashboard');
            }

            if ($user->hasRole('admin-gedung')) {
                return redirect()->route('gedung.dashboard');
            }

<<<<<<< HEAD
            if ($user->hasRole('karyawan-gedung')) {
                return redirect()->route('karyawan.gedung.dashboard');
=======
            if ($user->hasRole('admin-atk')) {
                return redirect()->route('atk.dashboard');
>>>>>>> b93b577 (feat(atk): add ATK module (dashboard, master barang, master jenis, migrations, routes, controllers) and modern UI updates)
            }

            // Default redirect if no specific role match found (or add other role checks here)
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
