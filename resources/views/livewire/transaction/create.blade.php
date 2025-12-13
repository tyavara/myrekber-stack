<div class="min-h-screen bg-gray-50/50 pt-6 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Buat Transaksi Baru</h1>
            <p class="mt-2 text-sm text-gray-500">Isi detail transaksi escrow dengan aman dan mudah.</p>
        </div>

        @if (session()->has('error') || $error)
            <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <span class="font-bold block">Terjadi Kesalahan</span>
                    <span class="text-sm">{{ session('error') ?: $error }}</span>
                </div>
            </div>
        @endif

        <form wire:submit.prevent="store" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-8 space-y-6">
                
                <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
                    
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-3 ml-1">Saya Bertindak Sebagai</label>
                        <div class="grid grid-cols-2 gap-2 p-1.5 bg-gray-100/80 rounded-2xl border border-gray-200">
                            
                            <button type="button" wire:click="$set('isBuyerRole', true)" 
                                class="flex items-center justify-center gap-2.5 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 ease-in-out
                                {{ $isBuyerRole 
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 ring-1 ring-indigo-500' 
                                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Pembeli
                            </button>
                            
                            <button type="button" wire:click="$set('isBuyerRole', false)" 
                                class="flex items-center justify-center gap-2.5 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 ease-in-out
                                {{ !$isBuyerRole 
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 ring-1 ring-indigo-500' 
                                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                Penjual
                            </button>
                        </div>
                    </div>

                    <div class="space-y-6">
                        
                        <div class="space-y-2">
                            <label for="counterpartyEmail" class="block text-sm font-semibold text-gray-700 ml-1">
                                Email @if($isBuyerRole) Penjual @else Pembeli @endif
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                                </div>
                                <input wire:model.live="sellerEmail" type="email" id="counterpartyEmail" 
                                    placeholder="nama@email.com" 
                                    class="w-full pl-11 pr-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all font-medium text-gray-800 placeholder-gray-400">
                            </div>
                            
                            @if ($sellerName)
                                <div class="flex items-center gap-2 mt-2 px-1 text-sm text-emerald-600 bg-emerald-50 w-fit py-1 px-3 rounded-full border border-emerald-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="font-bold">{{ $sellerName }}</span>
                                </div>
                            @endif
                            @error('sellerEmail') <span class="text-red-500 text-sm block px-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="amount" class="block text-sm font-semibold text-gray-700 ml-1">Nominal Transaksi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">Rp</span>
                                </div>
                                <input wire:model.live="amount" type="number" id="amount" placeholder="0"
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all font-medium text-gray-800 placeholder-gray-400">
                            </div>
                            @error('amount') <span class="text-red-500 text-sm block px-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="description" class="block text-sm font-semibold text-gray-700 ml-1">Deskripsi & Catatan</label>
                            <textarea wire:model.live="description" id="description" rows="4" 
                                placeholder="Jelaskan detail barang atau jasa..."
                                class="w-full px-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all font-medium text-gray-800 placeholder-gray-400 resize-none"></textarea>
                            @error('description') <span class="text-red-500 text-sm block px-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-8">
                
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100" wire:loading.delay.class="opacity-75" wire:target="amount">
                    <h3 class="font-bold text-gray-900 text-lg mb-6">Ringkasan Biaya</h3>

                    @if ((int)$amount > 0)
                        @php
                            $cleanAmount = (int)$amount;
                            // Panggil fungsi helper dari Livewire Component
                            $fee = $this->calculateAdminFee($cleanAmount); 
                            $total = $cleanAmount + $fee;
                        @endphp
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-gray-600 text-sm">
                                <span>Harga Produk</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($cleanAmount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-600 text-sm">
                                <div class="flex items-center gap-1">
                                    <span>Biaya Layanan</span>
                                    
                                    @if($feeSettings['type'] == 'percentage')
                                        <span class="text-xs bg-gray-100 px-1.5 py-0.5 rounded text-gray-500">{{ $feeSettings['value'] }}%</span>
                                    @elseif($feeSettings['type'] == 'scaling')
                                        <span class="text-xs bg-gray-100 px-1.5 py-0.5 rounded text-gray-500" title="Fee bertingkat">Kelipatan</span>
                                    @endif
                                </div>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($fee, 0, ',', '.') }}</span>
                            </div>

                            <div class="pt-4 border-t border-gray-100 mt-4">
                                <div class="flex justify-between items-end">
                                    <span class="text-gray-500 font-medium text-sm">Total Bayar</span>
                                    <span class="text-2xl font-extrabold text-indigo-600">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <p class="text-gray-400 text-sm">Masukkan nominal untuk melihat rincian.</p>
                        </div>
                    @endif
                </div>

                <button type="submit" 
                    class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 hover:-translate-y-0.5 transition-all duration-200 disabled:bg-gray-300 disabled:shadow-none disabled:translate-y-0 disabled:cursor-not-allowed flex justify-center items-center gap-2 group"
                    {{ !$sellerId || $error || (int)$amount <= 0 || empty($description) ? 'disabled' : '' }}>
                    
                    @if($isBuyerRole)
                        <span>Lanjut Pembayaran</span>
                    @else
                        <span>Buat Tagihan</span>
                    @endif
                    
                    <svg class="w-5 h-5 group-enabled:group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>

                <div class="flex items-center justify-center gap-2 text-xs text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Dilindungi sistem Escrow aman.</span>
                </div>
            </div>
            
        </form>
    </div>
</div>