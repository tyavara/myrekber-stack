<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SecuritySettings extends Component
{
    public $pin;
    public $pin_confirmation;
    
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

    // --- GENERATOR MANUAL (Tanpa Library) ---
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

    // --- LOGIC GOOGLE 2FA (FIX GAMBAR MUNCUL) ---
    public function showQrCode()
    {
        $this->errorMessage = null;

        try {
            $user = Auth::user();
            
            // 1. Buat Secret Key jika belum ada
            if (!$this->secretKey) {
                $this->secretKey = $this->generateBase32Secret(16);
            }

            // 2. Susun Link OTP (Standard Protocol)
            $appName = 'MyRekber';
            $email = $user->email;
            
            $label = rawurlencode($appName . ':' . $email);
            $issuer = rawurlencode($appName);
            
            // Link yang akan dibaca oleh HP
            $otpAuthUrl = "otpauth://totp/{$label}?secret={$this->secretKey}&issuer={$issuer}";
            
            // 3. GENERATE GAMBAR PAKE API QRSERVER (Lebih Stabil dari Google)
            // Ukuran 200x200 pixel
            $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($otpAuthUrl);
            
            // Masukkan sebagai tag HTML Image
            $this->qrCodeUrl = '<img src="' . $apiUrl . '" alt="Scan QR Code" class="w-full h-full object-contain">';
            
            // 4. Tampilkan
            $this->showQr = true;

        } catch (\Exception $e) {
            $this->errorMessage = "Gagal memuat QR: " . $e->getMessage();
        }
    }

    public function enable2FA()
    {
        $this->validate(['otp_code' => 'required|digits:6']);

        // Cek Library Verification
        if (!class_exists(\PragmaRX\Google2FA\Google2FA::class)) {
            $this->addError('otp_code', 'Library Google2FA tidak ditemukan. Jalankan "composer require pragmarx/google2fa"');
            return;
        }

        try {
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            
            // Verifikasi Kode
            $valid = $google2fa->verifyKey($this->secretKey, $this->otp_code, 1);

            if ($valid) {
                Auth::user()->update([
                    'google2fa_secret' => $this->secretKey,
                    'google2fa_enabled' => true
                ]);
                $this->showQr = false;
                session()->flash('success_2fa', '2FA Berhasil Diaktifkan!');
            } else {
                $this->addError('otp_code', 'Kode salah. Cek jam HP Anda.');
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