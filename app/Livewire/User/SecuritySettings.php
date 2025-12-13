<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SecuritySettings extends Component
{
    // --- PASSWORD VARS ---
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    // --- PIN VARS ---
    public $pin;
    public $pin_confirmation;
    
    // --- 2FA VARS ---
    public $qrCodeUrl;
    public $secretKey;
    public $otp_code;
    public $showQr = false;
    public $errorMessage;

    public function mount()
    {
        $user = Auth::user();
        $this->secretKey = $user->google2fa_secret ?? null;
    }

    // --- FITUR GANTI PASSWORD ---
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('success_password', 'Password berhasil diubah.');
    }

    // --- GENERATOR MANUAL ---
    private function generateBase32Secret($length = 16)
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $chars[rand(0, 31)];
        }
        return $secret;
    }

    // --- LOGIC PIN ---
    public function updatePin()
    {
        $this->validate(['pin' => 'required|digits:6|confirmed']);
        Auth::user()->update(['security_pin' => Hash::make($this->pin)]);
        session()->flash('success_pin', 'Security PIN berhasil disimpan.');
        $this->reset(['pin', 'pin_confirmation']);
    }

    // --- LOGIC GOOGLE 2FA ---
    public function showQrCode()
    {
        $this->errorMessage = null;
        try {
            $user = Auth::user();
            if (!$this->secretKey) {
                $this->secretKey = $this->generateBase32Secret(16);
            }
            $appName = 'MyRekber';
            $email = $user->email;
            $label = rawurlencode($appName . ':' . $email);
            $issuer = rawurlencode($appName);
            $otpAuthUrl = "otpauth://totp/{$label}?secret={$this->secretKey}&issuer={$issuer}";
            $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($otpAuthUrl);
            $this->qrCodeUrl = '<img src="' . $apiUrl . '" alt="Scan QR Code" class="w-full h-full object-contain">';
            $this->showQr = true;
        } catch (\Exception $e) {
            $this->errorMessage = "Gagal memuat QR: " . $e->getMessage();
        }
    }

    public function enable2FA()
    {
        $this->validate(['otp_code' => 'required|digits:6']);
        if (!class_exists(\PragmaRX\Google2FA\Google2FA::class)) {
            $this->addError('otp_code', 'Library Google2FA tidak ditemukan.');
            return;
        }
        try {
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            $valid = $google2fa->verifyKey($this->secretKey, $this->otp_code, 1);
            if ($valid) {
                Auth::user()->update([
                    'google2fa_secret' => $this->secretKey,
                    'google2fa_enabled' => true
                ]);
                $this->showQr = false;
                session()->flash('success_2fa', '2FA Berhasil Diaktifkan!');
            } else {
                $this->addError('otp_code', 'Kode salah.');
            }
        } catch (\Exception $e) {
            $this->addError('otp_code', 'Error Verifikasi: ' . $e->getMessage());
        }
    }

    public function disable2FA()
    {
        Auth::user()->update(['google2fa_enabled' => false]);
        $this->showQr = false;
        $this->secretKey = null;
        session()->flash('success_2fa', '2FA Dinonaktifkan.');
    }

    public function render()
    {
        return view('livewire.user.security-settings');
    }
}