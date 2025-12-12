<div class="min-h-screen flex items-center justify-center bg-slate-50 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 border border-slate-100 text-center">

        <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
        </div>

        <h2 class="text-2xl font-bold text-slate-800">Verifikasi 2-Langkah</h2>
        <p class="text-sm text-slate-500 mt-2 mb-6">Masukkan 6 digit kode dari aplikasi Google Authenticator Anda.</p>

        <form wire:submit="verify">
            <input wire:model="code" type="text" inputmode="numeric" maxlength="6" autofocus
                class="w-full text-center text-3xl tracking-[0.5em] font-bold py-3 rounded-xl border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 text-slate-800 placeholder:text-slate-200" 
                placeholder="000000">

            @error('code') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

            <button type="submit" class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-indigo-200">
                Verifikasi Masuk
            </button>
        </form>

        <a href="{{ route('login') }}" class="block mt-6 text-xs text-slate-400 hover:text-slate-600">Kembali ke Login</a>
    </div>
</div>