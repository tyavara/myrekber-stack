<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnforceTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Cek 1: Apakah user login dan role-nya 'user'?
        // Cek 2: Apakah 2FA belum aktif?
        if ($user && $user->role === 'user' && !$user->google2fa_enabled) {
            
            // PENTING: Kita harus mengecualikan route 'user.security' 
            // agar tidak terjadi infinite loop (redirect berulang-ulang).
            // Kita juga harus mengecualikan logout dan proses livewire.
            
            $allowedRoutes = [
                'user.security',
                'logout',
                'livewire.update', // Wajib agar komponen Livewire tetap jalan
                'livewire.upload-file',
                'livewire.preview-file',
            ];

            if (!in_array($request->route()->getName(), $allowedRoutes) && !$request->routeIs('livewire.*')) {
                
                // Redirect paksa ke halaman keamanan
                return redirect()->route('user.security')
                    ->with('errorMessage', 'Demi keamanan transaksi, Anda WAJIB mengaktifkan 2FA terlebih dahulu sebelum melanjutkan.');
            }
        }

        return $next($request);
    }
}