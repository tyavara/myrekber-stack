<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// PERBAIKAN: Gunakan namespace Google2FAQRCode, bukan Google2FA biasa
use PragmaRX\Google2FAQRCode\Google2FA; 

class SecuritySettings extends Component
{
    // Password
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    // PIN
    public $current_pin;
    public $pin;
    public $pin_confirmation;
    public $password_for_pin_reset;
    public $isForgotPin = false;

    // 2FA
    public $qrCodeSvg;
    public $secretKey;
    public $one_time_password;
    public $showingQrCode = false;

    // app/Livewire/User/SecuritySettings.php

public function render()
{
    // Kita ambil ulang data user langsung dari database agar status PIN 100% akurat
    $user = \App\Models\User::find(Auth::id());

    return view('livewire.user.security-settings', [
        'user' => $user
    ]);
}

    // --- LOGIC PIN ---
    public function toggleForgotPin()
    {
        $this->isForgotPin = !$this->isForgotPin;
        $this->reset(['current_pin', 'password_for_pin_reset', 'pin', 'pin_confirmation']);
    }

    public function updatePin()
    {
        $user = Auth::user();
        $hasPin = !is_null($user->security_pin);

        $rules = ['pin' => 'required|digits:6|confirmed'];

        if ($this->isForgotPin) {
            $rules['password_for_pin_reset'] = 'required|current_password';
        } elseif ($hasPin) {
            $rules['current_pin'] = [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!Hash::check($value, $user->security_pin)) {
                        $fail('PIN saat ini salah.');
                    }
                },
            ];
        }

        $this->validate($rules);

        $user->update(['security_pin' => Hash::make($this->pin)]);
        
        Auth::user()->refresh(); 

        $this->reset(['current_pin', 'pin', 'pin_confirmation', 'password_for_pin_reset', 'isForgotPin']);
        session()->flash('message', 'Security PIN berhasil diperbarui!');
    }

    // --- LOGIC 2FA ---
    public function showEnableTwoFactor()
    {
        $google2fa = new Google2FA(); // Sekarang class ini sudah punya method getQRCodeInline
        $this->secretKey = $google2fa->generateSecretKey();
        
        try {
            // Method ini sekarang akan berjalan lancar
            $this->qrCodeSvg = $google2fa->getQRCodeInline(
                config('app.name'),
                Auth::user()->email,
                $this->secretKey
            );
            $this->showingQrCode = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuat QR Code. Pastikan library terinstall: ' . $e->getMessage());
        }
    }

    public function confirmTwoFactor()
{
    $this->validate(['one_time_password' => 'required|digits:6']);

    $google2fa = new Google2FA();
    
    if ($google2fa->verifyKey($this->secretKey, $this->one_time_password)) {
        Auth::user()->update([
            'google2fa_secret' => $this->secretKey,
            'google2fa_enabled_at' => now(),
        ]);

        Auth::user()->refresh();

        // --- TAMBAHKAN BARIS INI ---
        // Menandai session bahwa user sudah lolos 2FA
        session(['2fa_verified' => true]); 
        // ---------------------------

        $this->showingQrCode = false;
        $this->reset(['one_time_password', 'secretKey', 'qrCodeSvg']);
        session()->flash('message', '2FA berhasil diaktifkan!');
        
        return redirect()->route('user.security');
    } else {
        $this->addError('one_time_password', 'Kode OTP salah.');
    }
}

    public function disableTwoFactor()
    {
        Auth::user()->update([
            'google2fa_secret' => null,
            'google2fa_enabled_at' => null,
        ]);
        
        Auth::user()->refresh();

        session()->flash('message', '2FA dinonaktifkan.');
    }

    // --- LOGIC PASSWORD ---
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update(['password' => Hash::make($this->new_password)]);
        
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('message', 'Password berhasil diperbarui.');
    }
}