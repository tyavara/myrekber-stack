<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // <--- INI YANG SEBELUMNYA KURANG
use App\Models\User;

#[Layout('components.layouts.guest')] 
#[Title('Sign In - Admin')]
class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        // Cari user berdasarkan email
        $user = User::where('email', $this->email)->first();

        // Cek apakah user ada DAN password cocok (Manual Check)
        if ($user && Hash::check($this->password, $user->password)) {
            
            // 1. CEK 2FA (Google Authenticator)
            if ($user->google2fa_enabled) {
                // Simpan ID sementara di session
                session(['2fa:user_id' => $user->id]);
                // Redirect ke halaman verifikasi OTP
                return redirect()->route('login.challenge');
            }

            // 2. Jika 2FA Mati, Lakukan Login Biasa
            Auth::login($user, $this->remember);
            session()->regenerate();

            // Redirect sesuai Role
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('user.dashboard'));
        }

        // Jika login gagal
        $this->addError('email', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}