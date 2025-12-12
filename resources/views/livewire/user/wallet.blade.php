<div class="space-y-6">
    
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dompet & Pencairan</h1>
        <p class="text-sm text-slate-500">Kelola saldo dan tarik dana ke rekening bank Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl p-8 text-white shadow-xl">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium mb-1">Saldo Tersedia</p>
                        <h2 class="text-4xl font-bold tracking-tight">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</h2>
                    </div>
                    <div class="p-2 bg-white/20 backdrop-blur-sm rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>

                <div class="relative z-10 mt-8 flex justify-between items-end">
                    <div>
                        <p class="text-xs text-indigo-200 uppercase tracking-wider mb-1">Pemilik Akun</p>
                        <p class="font-medium tracking-wide">{{ auth()->user()->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-indigo-200">Escrow Secure</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">Riwayat Penarikan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Bank</th>
                                <th class="px-6 py-3">Jumlah</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($withdrawals as $wd)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-3 text-slate-600">{{ $wd->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-3 text-slate-800 font-medium">
                                        {{ $wd->bank_name }} <span class="text-slate-400 text-xs">- {{ $wd->account_number }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-red-600 font-bold">- Rp {{ number_format($wd->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold
                                            {{ $wd->status == 'completed' ? 'bg-green-100 text-green-700' : 
                                              ($wd->status == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                            {{ ucfirst($wd->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">Belum ada riwayat penarikan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                    {{ $withdrawals->links() }}
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm sticky top-24">
                <h3 class="font-bold text-slate-800 text-lg mb-1">Tarik Dana</h3>
                <p class="text-sm text-slate-500 mb-6">Dana akan dikirim maksimal 1x24 jam.</p>

                @if (session()->has('message'))
                    <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm mb-4 border border-green-200">
                        {{ session('message') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm mb-4 border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <form wire:submit.prevent="requestWithdrawal" class="space-y-5">
                    
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-slate-700">Bank Tujuan</label>
                        {{-- Added p-3 --}}
                        <select wire:model="bank_name" class="w-full p-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-white">
                            <option value="">Pilih Bank</option>
                            <option value="BCA">BCA</option>
                            <option value="BRI">BRI</option>
                            <option value="BNI">BNI</option>
                            <option value="MANDIRI">Mandiri</option>
                            <option value="DANA">DANA (E-Wallet)</option>
                            <option value="OVO">OVO (E-Wallet)</option>
                            <option value="GOPAY">GoPay (E-Wallet)</option>
                        </select>
                        @error('bank_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-slate-700">Nomor Rekening / E-Wallet</label>
                        {{-- Added p-3 --}}
                        <input type="number" wire:model="account_number" placeholder="Contoh: 1234567890" 
                               class="w-full p-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @error('account_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-slate-700">Atas Nama (A.N)</label>
                        {{-- Added p-3 --}}
                        <input type="text" 
                               wire:model="account_name" 
                               placeholder="Nama Pemilik Rekening"
                               class="w-full p-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                               autocomplete="off">
                        @error('account_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-slate-700">Nominal Penarikan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 text-sm font-bold">Rp</span>
                            </div>
                            {{-- Added py-3 (vertical padding) --}}
                            <input type="number" wire:model="amount" placeholder="0" 
                                   class="w-full py-3 pl-10 pr-4 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm font-medium">
                        </div>
                        <div class="flex justify-between mt-1 px-1">
                            @error('amount') 
                                <span class="text-red-500 text-xs">{{ $message }}</span> 
                            @else
                                <span class="text-xs text-slate-400">Min. Rp 50.000</span>
                            @enderror
                            <button type="button" wire:click="$set('amount', {{ auth()->user()->balance }})" class="text-xs text-indigo-600 font-bold hover:underline">Tarik Semua</button>
                        </div>
                    </div>

                    <div class="space-y-1 pt-2 border-t border-slate-100">
                        <label class="block text-sm font-medium text-slate-700">PIN Keamanan</label>
                        {{-- Added p-3 --}}
                        <input type="password" 
                               wire:model="pin" 
                               placeholder="Masukkan 6 digit PIN"
                               class="w-full p-3 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm tracking-widest placeholder:tracking-normal"
                               autocomplete="new-password">
                        @error('pin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" 
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg text-sm font-bold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200 disabled:bg-slate-300 disabled:cursor-not-allowed mt-2"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Ajukan Penarikan</span>
                        <span wire:loading>Memproses...</span>
                    </button>

                </form>
            </div>
        </div>

    </div>
</div>