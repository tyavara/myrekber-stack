<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8 pb-24">
    
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pusat Keamanan</h1>
            <p class="text-slate-500 mt-2 text-base">Atur lapisan perlindungan ganda untuk akun dan transaksi Anda.</p>
        </div>
        
        <div class="flex items-center gap-3 px-5 py-3 rounded-2xl border 
            {{ auth()->user()->google2fa_enabled && auth()->user()->security_pin 
                ? 'bg-emerald-50 border-emerald-100 text-emerald-800' 
                : 'bg-amber-50 border-amber-100 text-amber-800' }}">
            
            <div class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 
                    {{ auth()->user()->google2fa_enabled && auth()->user()->security_pin ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 
                    {{ auth()->user()->google2fa_enabled && auth()->user()->security_pin ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
            </div>
            
            <span class="font-bold text-sm">
                @if(auth()->user()->google2fa_enabled && auth()->user()->security_pin)
                    Keamanan Maksimal
                @else
                    Perlu Tindakan
                @endif
            </span>
        </div>
    </div>

    @if($errorMessage || session('errorMessage'))
        <div class="mb-8 p-4 bg-red-50 text-red-700 rounded-2xl border border-red-100 flex items-start gap-4 animate-bounce-in shadow-sm">
            <div class="bg-red-100 p-2 rounded-full flex-shrink-0">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <h4 class="font-bold text-red-800">Perhatian</h4>
                <p class="text-sm mt-1 font-medium leading-relaxed">
                    {{ $errorMessage ?? session('errorMessage') }}
                </p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col h-full relative group hover:border-indigo-100 transition-colors">
            <div class="p-8 pb-0">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800">PIN Transaksi</h2>
                <p class="text-sm text-slate-500 mt-2">6 digit angka untuk validasi penarikan dana.</p>
                
                <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 bg-slate-50 rounded-lg border border-slate-100">
                    <div class="w-2 h-2 rounded-full {{ auth()->user()->security_pin ? 'bg-green-500' : 'bg-slate-300' }}"></div>
                    <span class="text-xs font-bold {{ auth()->user()->security_pin ? 'text-green-700' : 'text-slate-500' }}">
                        {{ auth()->user()->security_pin ? 'Sudah Diatur' : 'Belum Diatur' }}
                    </span>
                </div>
            </div>

            <div class="p-8 mt-auto">
                @if(session('success_pin'))
                    <div class="mb-4 p-3 bg-green-50 text-green-700 text-xs font-bold rounded-xl flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success_pin') }}
                    </div>
                @endif

                <form wire:submit="updatePin" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wide mb-2 text-center">PIN Baru</label>
                        <input wire:model="pin" type="password" maxlength="6" inputmode="numeric" class="w-full text-center text-2xl tracking-[0.5em] font-bold text-slate-800 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500" placeholder="••••••">
                        @error('pin') <span class="text-red-500 text-xs font-bold mt-2 block text-center">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wide mb-2 text-center">Konfirmasi</label>
                        <input wire:model="pin_confirmation" type="password" maxlength="6" inputmode="numeric" class="w-full text-center text-2xl tracking-[0.5em] font-bold text-slate-800 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500" placeholder="••••••">
                    </div>
                    <button type="submit" class="w-full py-4 bg-slate-800 text-white rounded-xl font-bold hover:bg-slate-900 transition shadow-lg">Simpan PIN</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col h-full relative group hover:border-blue-100 transition-colors">
            <div class="p-8 pb-0">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold border {{ auth()->user()->google2fa_enabled ? 'bg-green-50 text-green-700 border-green-100' : 'bg-slate-50 text-slate-500 border-slate-200' }}">
                        <div class="w-2 h-2 rounded-full {{ auth()->user()->google2fa_enabled ? 'bg-green-500 animate-pulse' : 'bg-slate-400' }}"></div>
                        {{ auth()->user()->google2fa_enabled ? 'AKTIF' : 'NON-AKTIF' }}
                    </div>
                </div>
                <h2 class="text-xl font-bold text-slate-800">Authenticator (2FA)</h2>
                <p class="text-sm text-slate-500 mt-2">Wajibkan kode OTP dari aplikasi HP saat login.</p>
            </div>

            <div class="p-8 mt-auto">
                @if(session('success_2fa'))
                    <div class="mb-6 p-3 bg-green-50 text-green-700 text-xs font-bold rounded-xl flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success_2fa') }}
                    </div>
                @endif

                @if(!auth()->user()->google2fa_enabled)
                    @if(!$showQr)
                        <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100 mb-6">
                            <p class="text-xs text-blue-800 font-medium">🛡️ Fitur ini wajib diaktifkan untuk keamanan akun Anda.</p>
                        </div>
                        <button wire:click="showQrCode" wire:loading.attr="disabled" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all flex justify-center items-center gap-2">
                            <span wire:loading.remove wire:target="showQrCode">Setup 2FA Sekarang</span>
                            <span wire:loading wire:target="showQrCode" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyiapkan...
                            </span>
                        </button>
                    @else
                        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 animate-in fade-in slide-in-from-top-4">
                            <div class="mb-6">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3 block">1. Scan QR Code</label>
                                <div class="flex flex-col sm:flex-row gap-4 items-center">
                                    <div class="bg-white p-2 rounded-xl shadow-sm border border-slate-100 w-40 h-40 flex items-center justify-center flex-shrink-0">
                                        @if($qrCodeUrl) {!! $qrCodeUrl !!} @else <div class="text-[10px] text-center text-slate-400">Gagal memuat QR.<br>Gunakan kode manual.</div> @endif
                                    </div>
                                    <div class="flex-1 w-full">
                                        <p class="text-[10px] text-slate-400 mb-1">Kode Manual:</p>
                                        <div class="bg-white border border-slate-200 rounded-lg p-2.5 flex items-center justify-between cursor-pointer hover:border-indigo-300 transition-colors" onclick="navigator.clipboard.writeText('{{ $secretKey }}'); alert('Tersalin!');">
                                            <code class="text-xs font-mono font-bold text-indigo-700 tracking-wider break-all">{{ $secretKey }}</code>
                                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border-t border-slate-200 pt-5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3 block">2. Masukkan kode yang tertera di Google Authenticator</label>
                                <div class="flex gap-3">
                                    <input wire:model="otp_code" type="text" maxlength="6" inputmode="numeric" class="flex-1 bg-white text-slate-800 text-center font-mono font-bold text-xl rounded-xl border border-slate-300 focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 tracking-[0.5em] shadow-sm transition-all" placeholder="000000">
                                    <button wire:click="enable2FA" class="px-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm shadow-md transition-transform active:scale-95">Aktifkan</button>
                                </div>
                                @error('otp_code') <span class="text-red-500 text-xs font-bold mt-2 block flex items-center gap-1 animate-pulse"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif
                @else
                    <div class="mt-4 p-4 bg-green-50 border border-green-100 rounded-2xl flex gap-3 items-start">
                        <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div><h4 class="text-sm font-bold text-green-800">Akun Terlindungi</h4><p class="text-xs text-green-700 mt-1">Anda aman sekarang.</p></div>
                    </div>
                    <button wire:click="disable2FA" wire:confirm="Matikan 2FA?" class="w-full mt-6 py-3 border border-red-200 text-red-600 rounded-xl text-sm font-bold hover:bg-red-50 transition-colors">Nonaktifkan 2FA</button>
                @endif
            </div>
        </div>
    </div>
</div>