<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
// TAMBAHKAN BARIS DI BAWAH INI
use Illuminate\Support\Facades\Auth; 

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ganti auth() menjadi Auth::
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        return redirect('/dashboard')->with('error', 'Halaman ini khusus Admin!');
    }
}
