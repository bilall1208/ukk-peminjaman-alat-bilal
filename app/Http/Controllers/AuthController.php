<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['username' => 'required', 'password' => 'required']);

        if (!Auth::attempt($data + ['status' => 'aktif'])) {
            return back()->withInput()->with('error', 'Username atau kata sandi salah, atau akun tidak aktif.');
        }

        $request->session()->regenerate();
        LogAktivitas::catat('Login');

        return redirect()->route(Auth::user()->role . '.dashboard');
    }

    public function logout(Request $request)
    {
        LogAktivitas::catat('Logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
