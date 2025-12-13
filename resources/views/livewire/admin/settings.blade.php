<div class="max-w-5xl mx-auto pb-10">
    <x-slot name="title">Pengaturan Sistem</x-slot>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Pengaturan Rekber</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola biaya layanan dan metode pembayaran transaksi.</p>
        </div>
        <button wire:click="save" wire:loading.attr="disabled" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all flex items-center gap-2">
            <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <svg wire:loading class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            Simpan Perubahan
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium">{{ session('message') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Skema Biaya Admin
                    </h2>
                </div>
                
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Tipe Perhitungan Biaya</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="cursor-pointer relative">
                                <input type="radio" wire:model.live="fee_type" value="percentage" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 hover:border-indigo-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all text-center h-full flex flex-col justify-center items-center gap-2">
                                    <span class="text-lg font-bold text-slate-700 peer-checked:text-indigo-700">% Persentase</span>
                                    <span class="text-xs text-slate-500">Contoh: 5% dari total</span>
                                </div>
                            </label>

                            <label class="cursor-pointer relative">
                                <input type="radio" wire:model.live="fee_type" value="fixed" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 hover:border-indigo-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all text-center h-full flex flex-col justify-center items-center gap-2">
                                    <span class="text-lg font-bold text-slate-700 peer-checked:text-indigo-700">Rp Tetap</span>
                                    <span class="text-xs text-slate-500">Contoh: Rp 10.000 flat</span>
                                </div>
                            </label>

                            <label class="cursor-pointer relative">
                                <input type="radio" wire:model.live="fee_type" value="scaling" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 hover:border-indigo-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all text-center h-full flex flex-col justify-center items-center gap-2">
                                    <span class="text-lg font-bold text-slate-700 peer-checked:text-indigo-700">Kelipatan</span>
                                    <span class="text-xs text-slate-500">Contoh: Rp 5rb per 1 Juta</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-200">
                        @if($fee_type === 'percentage')
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Persentase Fee (%)</label>
                                <div class="relative">
                                    <input type="number" wire:model="fee_value" step="0.1" class="w-full pl-4 pr-12 py-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-bold text-lg">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-500 font-bold">%</div>
                                </div>
                            </div>
                        @elseif($fee_type === 'fixed')
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nominal Fee Tetap (Rp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 font-bold">Rp</div>
                                    <input type="number" wire:model="fee_value" class="w-full pl-12 pr-4 py-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-bold text-lg">
                                </div>
                            </div>
                        @elseif($fee_type === 'scaling')
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Biaya Admin (Rp)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 font-bold text-xs">Rp</div>
                                        <input type="number" wire:model="scaling_nominal" class="w-full pl-10 pr-4 py-2.5 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-bold">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Per Kelipatan (Rp)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 font-bold text-xs">Rp</div>
                                        <input type="number" wire:model="scaling_threshold" class="w-full pl-10 pr-4 py-2.5 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-bold">
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        Metode Pembayaran
                    </h2>
                    <button wire:click="addPaymentMethod" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition-colors">
                        + Tambah Metode
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    @forelse($payment_methods as $index => $method)
                        <div class="relative bg-white border border-slate-200 rounded-xl p-4 transition-all hover:shadow-md hover:border-indigo-200 group">
                            <button wire:click="removePaymentMethod({{ $index }})" class="absolute top-2 right-2 text-slate-300 hover:text-red-500 transition-colors p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 mb-1">Tipe</label>
                                    <select wire:model.live="payment_methods.{{ $index }}.type" class="w-full text-sm rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5">
                                        <option value="bank">Transfer Bank / E-Wallet</option>
                                        <option value="qris">QRIS (Scan)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 mb-1">Nama Bank / Provider</label>
                                    <input type="text" wire:model="payment_methods.{{ $index }}.bank_name" placeholder="Contoh: BCA / GoPay" class="w-full text-sm rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5">
                                </div>

                                @if($method['type'] === 'bank')
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 mb-1">Nomor Rekening</label>
                                        <input type="text" wire:model="payment_methods.{{ $index }}.account_number" placeholder="1234567890" class="w-full text-sm rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 font-mono px-4 py-2.5">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 mb-1">Atas Nama</label>
                                        <input type="text" wire:model="payment_methods.{{ $index }}.account_name" placeholder="PT Rekber Aman" class="w-full text-sm rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5">
                                    </div>
                                @else
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-500 mb-1">Upload QRIS (Gambar)</label>
                                        <div class="flex items-center gap-4">
                                            <div class="w-20 h-20 bg-slate-100 rounded-lg border border-dashed border-slate-300 flex items-center justify-center text-slate-400 text-xs text-center overflow-hidden relative">
                                                @if(isset($payment_methods[$index]['new_qris']) && $payment_methods[$index]['new_qris'])
                                                    <img src="{{ $payment_methods[$index]['new_qris']->temporaryUrl() }}" class="w-full h-full object-cover">
                                                @elseif(isset($payment_methods[$index]['qris_path']) && $payment_methods[$index]['qris_path'])
                                                    <img src="{{ Storage::url($payment_methods[$index]['qris_path']) }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="p-1">No Img</span>
                                                @endif
                                                
                                                <div wire:loading wire:target="payment_methods.{{ $index }}.new_qris" class="absolute inset-0 bg-white/80 flex items-center justify-center">
                                                    <svg class="animate-spin w-5 h-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                </div>
                                            </div>
                                            
                                            <div class="flex-1">
                                                <input type="file" wire:model="payment_methods.{{ $index }}.new_qris" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                                                <p class="text-[10px] text-slate-400 mt-1">Format: JPG/PNG, Max: 1MB</p>
                                                @error("payment_methods.{$index}.new_qris") <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="mt-3 flex items-center gap-2">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="payment_methods.{{ $index }}.is_active" class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                                    <span class="ml-2 text-xs font-medium text-slate-600">Aktifkan Metode Ini</span>
                                </label>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                            <p class="text-sm text-slate-500">Belum ada metode pembayaran.</p>
                            <button wire:click="addPaymentMethod" class="mt-2 text-indigo-600 font-bold text-sm hover:underline">Tambah Sekarang</button>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200">
                <h3 class="font-bold text-lg mb-2">Simulasi Biaya</h3>
                <p class="text-indigo-100 text-sm mb-4">Contoh perhitungan biaya admin berdasarkan pengaturan saat ini.</p>
                
                <div class="bg-indigo-700/50 rounded-xl p-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-indigo-200">Transaksi:</span>
                        <span class="font-mono">Rp 1.000.000</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-indigo-500/30">
                        <span>Biaya Admin:</span>
                        <span>
                            @if($fee_type === 'percentage')
                                Rp {{ number_format(1000000 * ($fee_value / 100), 0, ',', '.') }}
                            @elseif($fee_type === 'fixed')
                                Rp {{ number_format($fee_value, 0, ',', '.') }}
                            @else
                                Rp {{ number_format(ceil(1000000 / ((int)$scaling_threshold ?: 1)) * (int)$scaling_nominal, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-3 text-sm">Tips Pengaturan</h3>
                <ul class="space-y-3 text-sm text-slate-600 list-disc list-inside">
                    <li>Gunakan <strong>Persentase</strong> untuk keuntungan proporsional transaksi besar.</li>
                    <li>Gunakan <strong>Kelipatan</strong> jika ingin biaya adil berdasarkan range nominal (misal: fee naik setiap kelipatan 1 juta).</li>
                    <li>Pastikan minimal satu metode pembayaran <strong>Aktif</strong> agar user bisa bertransaksi.</li>
                </ul>
            </div>
        </div>

    </div>
</div>