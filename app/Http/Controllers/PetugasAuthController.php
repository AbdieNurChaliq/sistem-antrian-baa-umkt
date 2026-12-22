<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasAuthController extends Controller
{
    public function showLogin()
    {
        return view('petugas.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $usernameBenar = config('services.petugas.username');
        $passwordHash = config('services.petugas.password_hash');

        if (
            $usernameBenar &&
            $passwordHash &&
            hash_equals($usernameBenar, $request->username) &&
            Hash::check($request->password, $passwordHash)
        ) {
            $request->session()->regenerate();

            session(['petugas_login' => true]);

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['login' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('petugas_login');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/petugas/login');
    }
}
