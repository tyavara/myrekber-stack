<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Keamanan Akun</h1>
        <p class="text-slate-500">Kelola Autentikasi 2 Faktor, PIN Transaksi, dan Password.</p>
    </div>

    @if (session('message'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3 animate-fade-in-down">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('message') }}
        </div>
    @endif
    
    @if (session('error'))
        <div class="p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border {{ $user->hasTwoFactorEnabled() ? 'border-slate-200' : 'border-red-300 ring-4 ring-red-50' }} overflow-hidden">
        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        1. Google Authenticator (2FA)
                        @if($user->hasTwoFactorEnabled())
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wide">Aktif</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-bold uppercase tracking-wide animate-pulse">Wajib Aktifkan</span>
                        @endif
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Wajib aktif untuk keamanan login dan transaksi. Gunakan aplikasi Google Authenticator.
                    </p>
                </div>
                
                <div class="shrink-0">
                    <div class="h-12 w-12 {{ $user->hasTwoFactorEnabled() ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }} rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>
            </div>

            @if(!$user->hasTwoFactorEnabled())
                @if(!$showingQrCode)
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4 mb-6">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <div>
                                <h3 class="text-sm font-bold text-red-800">Tindakan Diperlukan</h3>
                                <p class="text-sm text-red-700 mt-1">
                                    Sistem mewajibkan 2FA aktif sebelum Anda bisa melakukan transaksi apapun.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <button wire:click="showEnableTwoFactor" wire:loading.attr="disabled" class="px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 transition shadow-lg shadow-slate-200 disabled:opacity-70 disabled:cursor-wait">
                        <span wire:loading.remove wire:target="showEnableTwoFactor">Aktifkan 2FA Sekarang</span>
                        <span wire:loading wire:target="showEnableTwoFactor" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Memproses...
                        </span>
                    </button>
                @else
                    <div class="border-t border-slate-100 pt-6 mt-6">
                        <ol class="list-decimal list-inside space-y-4 text-sm text-slate-600 mb-6">
                            <li>Unduh aplikasi <strong>Google Authenticator</strong> di HP Anda.</li>
                            <li>Scan QR Code atau masukkan <strong>Kode Manual</strong> di bawah ini.</li>
                            <li>Masukkan 6 digit kode OTP yang muncul di aplikasi.</li>
                        </ol>

                        <div class="flex flex-col md:flex-row gap-8 items-start">
                            <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm">
                                {!! $qrCodeSvg !!}
                            </div>

                            <div class="flex-1 max-w-sm space-y-6">
                                
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                                        Kode Manual (Jika scan gagal)
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <code class="flex-1 bg-white px-3 py-2 rounded border border-slate-300 text-sm font-mono text-slate-700 font-bold break-all">
                                            {{ $secretKey }}
                                        </code>
                                        <button type="button" 
                                                onclick="navigator.clipboard.writeText('{{ $secretKey }}'); alert('Kode manual berhasil disalin!');"
                                                class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-white rounded border border-transparent hover:border-slate-200 transition"
                                                title="Salin Kode">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Masukkan Kode OTP</label>
                                    <input wire:model="one_time_password" type="text" placeholder="123456" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 text-center tracking-widest text-lg font-mono" maxlength="6">
                                    @error('one_time_password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex gap-2">
                                    <button wire:click="confirmTwoFactor" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                                        Konfirmasi
                                    </button>
                                    <button wire:click="$set('showingQrCode', false)" class="px-4 py-3 bg-slate-100 text-slate-600 text-sm font-bold rounded-xl hover:bg-slate-200">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="flex items-start gap-4 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                    <div class="bg-emerald-100 p-2 rounded-lg text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-emerald-900">Akun Terlindungi</h3>
                        <p class="text-sm text-emerald-700 mt-1">2FA aktif. Akun Anda aman dari akses yang tidak sah.</p>
                    </div>
                </div>
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <button wire:click="disableTwoFactor" wire:confirm="Yakin ingin menonaktifkan? Akun Anda akan menjadi rentan." class="text-sm text-red-600 hover:text-red-700 hover:underline font-medium">
                        Nonaktifkan 2FA (Tidak Disarankan)
                    </button>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        2. Security PIN
                        @if($user->security_pin)
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wide">Sudah Diatur</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wide">Belum Ada</span>
                        @endif
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        PIN 6-digit untuk validasi penarikan dana (Withdraw).
                    </p>
                </div>
                <div class="h-10 w-10 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
            </div>

            <form wire:submit="updatePin" class="max-w-xl space-y-5">
                
                @if($user->security_pin && !$isForgotPin)
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">PIN Saat Ini</label>
                        <input wire:model="current_pin" type="password" maxlength="6" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 tracking-widest transition-all" placeholder="******">
                        @error('current_pin') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        
                        <div class="mt-2 text-right">
                            <button type="button" wire:click="toggleForgotPin" class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline">
                                Lupa PIN Saya?
                            </button>
                        </div>
                    </div>
                @elseif($isForgotPin)
                    <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 mb-4">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-indigo-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <h3 class="text-sm font-bold text-indigo-900">Reset PIN</h3>
                                <p class="text-xs text-indigo-700 mt-1">Masukkan password login Anda untuk membuat PIN baru.</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Password Login</label>
                        <input wire:model="password_for_pin_reset" type="password" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('password_for_pin_reset') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">PIN Baru (6 Angka)</label>
                        <input wire:model="pin" type="password" maxlength="6" inputmode="numeric" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 tracking-widest transition-all" placeholder="******">
                        @error('pin') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Ulangi PIN Baru</label>
                        <input wire:model="pin_confirmation" type="password" maxlength="6" inputmode="numeric" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 tracking-widest transition-all" placeholder="******">
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        {{ $user->security_pin ? 'Perbarui PIN' : 'Buat PIN Baru' }}
                    </button>
                    
                    @if($isForgotPin)
                        <button type="button" wire:click="toggleForgotPin" class="text-sm text-slate-500 hover:text-slate-700 px-4">
                            Batal
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900 mb-6">3. Ganti Password</h2>
            <form wire:submit="updatePassword" class="max-w-xl space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Password Saat Ini</label>
                    <input wire:model="current_password" type="password" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    @error('current_password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Password Baru</label>
                        <input wire:model="new_password" type="password" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('new_password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Ulangi Password Baru</label>
                        <input wire:model="new_password_confirmation" type="password" class="w-full px-4 py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit" class="px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>