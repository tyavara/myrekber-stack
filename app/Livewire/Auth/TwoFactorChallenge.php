<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorChallenge extends Component
{
    public $code;

    public function mount()
    {
        // Jika user belum login, tendang ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika user tidak punya 2FA aktif, langsung ke dashboard
        if (!Auth::user()->hasTwoFactorEnabled()) {
            return redirect()->route('dashboard');
        }
    }

    public function verify()
    {
        $this->validate([
            'code' => 'required|digits:6',
        ]);

        $google2fa = new Google2FA();
        $user = Auth::user();

        // Verifikasi Kode
        $valid = $google2fa->verifyKey($user->google2fa_secret, $this->code);

        if ($valid) {
            // KUNCI UTAMA: Set session bahwa user ini sudah lolos 2FA
            session(['2fa_verified' => true]);

            return redirect()->route('dashboard');
        }

        $this->addError('code', 'Kode autentikasi salah.');
    }

    public function render()
    {
        return view('livewire.auth.two-factor-challenge')->layout('components.layouts.guest');
    }
}