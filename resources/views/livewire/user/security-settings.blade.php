<div class="max-w-7xl mx-auto py-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Keamanan Akun</h1>
        <p class="text-sm text-slate-500">Kelola password, PIN transaksi, dan 2FA.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-800">Ganti Password</h3>
            </div>

            <div class="p-6">
                @if (session()->has('success_password'))
                    <div class="mb-4 p-3 bg-green-50 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success_password') }}
                    </div>
                @endif

                <form wire:submit.prevent="updatePassword" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                        <input type="password" wire:model="current_password" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm">
                        @error('current_password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                        <input type="password" wire:model="new_password" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm">
                        @error('new_password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                        <input type="password" wire:model="new_password_confirmation" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-md shadow-indigo-200">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-800">PIN Transaksi</h3>
            </div>

            <div class="p-6">
                <div class="mb-4 bg-amber-50 text-amber-800 text-xs p-3 rounded-lg border border-amber-100">
                    PIN digunakan untuk penarikan dana. Jangan bagikan ke siapapun!
                </div>

                @if (session()->has('success_pin'))
                    <div class="mb-4 p-3 bg-green-50 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success_pin') }}
                    </div>
                @endif

                <form wire:submit.prevent="updatePin" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Set PIN Baru (6 Digit)</label>
                        <input type="password" wire:model="pin" maxlength="6" inputmode="numeric" placeholder="Contoh: 123456" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm tracking-widest font-bold text-center">
                        @error('pin') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi PIN</label>
                        <input type="password" wire:model="pin_confirmation" maxlength="6" inputmode="numeric" placeholder="Ulangi PIN" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm tracking-widest font-bold text-center">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-md shadow-emerald-200">
                            Simpan PIN
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-purple-100 text-purple-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-800">Authenticator (2FA)</h3>
            </div>

            <div class="p-6">
                @if (session()->has('success_2fa'))
                    <div class="mb-4 p-3 bg-green-50 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success_2fa') }}
                    </div>
                @endif

                @if(auth()->user()->google2fa_enabled)
                    <div class="text-center py-4">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            2FA Aktif
                        </div>
                        <p class="text-xs text-slate-500 mb-4">Akun Anda terlindungi dengan keamanan ganda.</p>
                        <button wire:click="disable2FA" class="text-red-500 text-sm hover:underline font-medium">Nonaktifkan 2FA</button>
                    </div>
                @else
                    <p class="text-sm text-slate-600 mb-4">Aktifkan 2FA untuk keamanan tambahan saat login.</p>
                    
                    @if($showQr)
                        <div class="mb-4 text-center bg-gray-50 p-4 rounded-lg border border-gray-100">
                            <div class="bg-white p-2 inline-block rounded-lg shadow-sm mb-3">
                                {!! $qrCodeUrl !!}
                            </div>
                            <p class="text-xs text-slate-500 mb-3">Scan QR ini dengan aplikasi Google Authenticator</p>
                            
                            <div class="flex gap-2">
                                <input type="text" wire:model="otp_code" placeholder="Kode 6 digit" class="flex-1 px-3 py-2 text-center rounded-lg border border-slate-300 text-sm tracking-widest font-bold">
                                <button wire:click="enable2FA" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-bold hover:bg-purple-700">Verifikasi</button>
                            </div>
                            @error('otp_code') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <button wire:click="showQrCode" class="w-full bg-slate-800 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition-all">
                            Setup 2FA Sekarang
                        </button>
                    @endif
                    
                    @if($errorMessage)
                        <p class="text-red-500 text-xs mt-2">{{ $errorMessage }}</p>
                    @endif
                @endif
            </div>
        </div>

    </div>
</div>