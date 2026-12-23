<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        // Akun yang dinonaktifkan langsung dikeluarkan
        if ($request->user()->status != 'aktif') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun tidak aktif.');
        }
        abort_unless(in_array($request->user()->role, $roles), 403);

        return $next($request);
    }
}
