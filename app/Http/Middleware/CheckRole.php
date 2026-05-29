<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah user login dan apakah rolenya sesuai (admin/pelanggan)
        if (Auth::check() && Auth::user()->role == $role) {
            return $next($request);
        }

        // Kalau nggak sesuai, tendang ke halaman home
        return redirect('/')->with('error', 'Waduh, kamu nggak punya akses ke sini!');
    }
}