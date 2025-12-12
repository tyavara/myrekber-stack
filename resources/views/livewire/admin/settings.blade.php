<div class="max-w-4xl mx-auto py-6">
    
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Pengaturan Rekber</h2>
        <p class="text-sm text-slate-500">Atur biaya layanan dan metode pembayaran.</p>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg border border-green-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <form wire:submit="save" class="p-6 space-y-6">
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Biaya Admin (Persen %)</label>
                <div class="relative mt-1 rounded-md shadow-sm w-full sm:w-1/3">
                    <input type="number" step="0.1" wire:model="admin_fee" 
                        class="block w-full rounded-md border-slate-300 pr-12 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                        placeholder="5">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <span class="text-slate-500 sm:text-sm">%</span>
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-500">Biaya ini akan ditambahkan otomatis ke total tagihan pembeli.</p>
                @error('admin_fee') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <hr class="border-slate-100">

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Instruksi Pembayaran</label>
                <p class="text-xs text-slate-500 mb-2">Tuliskan nomor rekening, QRIS, atau langkah-langkah pembayaran di sini.</p>
                
                <textarea wire:model="payment_instructions" rows="6" 
                    class="block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="Contoh: Transfer ke BCA 123456789 a.n PT Rekber Aman..."></textarea>
                
                @error('payment_instructions') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="inline-flex justify-center rounded-lg border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition-all">
                    <span wire:loading.remove>Simpan Perubahan</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>

        </form>
    </div>
</div>