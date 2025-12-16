<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->banned_at) {
            // Logout paksa
            Auth::logout();

            // Hapus sesi
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Redirect ke login dengan pesan error
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda telah ditangguhkan (Banned) oleh Administrator.',
            ]);
        }

        return $next($request);
    }
}