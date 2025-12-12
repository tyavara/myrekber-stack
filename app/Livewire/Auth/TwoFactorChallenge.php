<?php
namespace App\Livewire\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

#[Layout('components.layouts.guest')]
class TwoFactorChallenge extends Component
{
    public $code;

    public function verify()
{
    $this->validate(['code' => 'required|digits:6']);

    $userId = session('2fa:user_id');
    if (!$userId) return redirect()->route('login');

    $user = User::find($userId);
    
    // GANTI BAGIAN INI:
    $google2fa = app('pragmarx.google2fa'); // Panggil via app() helper
    $valid = $google2fa->verifyKey($user->google2fa_secret, $this->code);

    if ($valid) {
        Auth::login($user);
        session()->forget('2fa:user_id');
        session()->regenerate();

        return redirect()->intended(
            $user->role === 'admin' ? route('admin.dashboard') : route('user.dashboard')
        );
    }

    $this->addError('code', 'Kode OTP salah atau kadaluarsa.');
}

    public function render()
    {
        return view('livewire.auth.two-factor-challenge');
    }
}