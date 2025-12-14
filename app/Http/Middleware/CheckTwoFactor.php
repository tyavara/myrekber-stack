<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user) {
            // KONDISI 1: JIKA 2FA BELUM AKTIF
            if (!$user->hasTwoFactorEnabled()) {
                
                // --- UPDATE BARU DI SINI ---
                // Jika user adalah Admin, IZINKAN lewat (bypass) meskipun tidak punya 2FA.
                if ($user->role === 'admin') {
                    return $next($request);
                }
                // ---------------------------

                // Jika User biasa, PAKSA ke halaman security
                if (!$request->routeIs('user.security') && 
                    !$request->routeIs('logout') && 
                    !$request->routeIs('verification.*')) {
                    
                    return redirect()->route('user.security')
                        ->with('message', 'Demi keamanan, Anda WAJIB mengaktifkan 2FA sebelum melanjutkan.');
                }
            } 
            
            // KONDISI 2: JIKA 2FA SUDAH AKTIF (Admin yang sukarela pakai 2FA juga akan masuk sini)
            else {
                // Jangan redirect jika sedang di halaman input kode
                if ($request->routeIs('login.challenge')) {
                    return $next($request);
                }

                // Cek session verifikasi
                if (!session()->has('2fa_verified')) {
                    return redirect()->route('login.challenge');
                }
            }
        }

        return $next($request);
    }
}