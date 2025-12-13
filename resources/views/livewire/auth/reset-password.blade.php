<div class="min-h-screen flex">
    
    <div class="hidden lg:flex w-1/2 bg-slate-900 relative overflow-hidden items-center justify-center">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-purple-900 to-slate-900 opacity-90"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-purple-500 rounded-full blur-3xl opacity-20"></div>

        <div class="relative z-10 text-white max-w-lg px-10 text-center">
            <div class="mb-8 flex justify-center">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 shadow-xl mb-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
            </div>
            <h1 class="text-3xl font-bold tracking-tight mb-4">Password Baru</h1>
            <p class="text-indigo-200 text-lg leading-relaxed">
                Silakan buat password baru yang kuat untuk mengamankan kembali akun Anda.
            </p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-6 sm:p-12">
        <div class="w-full max-w-md space-y-8">
            
            <div class="text-center lg:text-left">
                <div class="lg:hidden flex justify-center mb-6">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Atur Ulang Password</h2>
            </div>

            <form wire:submit="resetPassword" class="mt-8 space-y-6">
                
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Email Address</label>
                    <input wire:model="email" type="email" readonly 
                        class="block w-full rounded-xl border-slate-200 bg-slate-100 text-slate-500 py-3.5 px-4 text-sm cursor-not-allowed">
                    @error('email') <span class="text-xs text-red-500 font-medium pl-1">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Password Baru</label>
                    <input wire:model="password" type="password" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 px-4 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 transition-all" 
                        placeholder="Minimal 8 karakter">
                    @error('password') <span class="text-xs text-red-500 font-medium pl-1">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Konfirmasi Password</label>
                    <input wire:model="password_confirmation" type="password" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 px-4 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 transition-all" 
                        placeholder="Ulangi password baru">
                </div>

                <button type="submit" 
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-200 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all hover:-translate-y-0.5 active:scale-95">
                    <span wire:loading.remove>Simpan Password Baru</span>
                    <span wire:loading>Memproses...</span>
                </button>
            </form>
        </div>
    </div>
</div>