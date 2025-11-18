<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login, arahkan ke halaman login
        if (!$request->session()->has('user')) {
            return redirect()->route('login.form')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika sudah login, lanjut ke halaman berikutnya
        return $next($request);
    }
}