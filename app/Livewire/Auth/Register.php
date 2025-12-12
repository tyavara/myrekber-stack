<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.guest')]
#[Title('Daftar Akun Baru')]
class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ];

    public function register()
    {
        $this->validate();

        // Buat User Baru
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
            'balance' => 0,
            'google2fa_enabled' => false, // Default belum aktif
        ]);

        // Login Otomatis
        Auth::login($user);

        // Flash Message untuk memberitahu user
        session()->flash('errorMessage', 'Pendaftaran berhasil! Demi keamanan, silakan aktifkan 2FA (Google Authenticator) sebelum melanjutkan.');

        // REDIRECT KE SECURITY (Bukan Dashboard)
        return redirect()->route('user.security');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}