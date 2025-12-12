<div class="max-w-7xl mx-auto py-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Kelola Penarikan Dana</h2>
            <p class="text-sm text-slate-500">Validasi permintaan pencairan saldo dari penjual.</p>
        </div>
        
        <div class="flex gap-3">
            <div class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm">
                <p class="text-xs text-slate-500 uppercase">Menunggu</p>
                <p class="text-lg font-bold text-amber-600">{{ \App\Models\Withdrawal::where('status', 'pending')->count() }}</p>
            </div>
            <div class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm">
                <p class="text-xs text-slate-500 uppercase">Total Cair</p>
                <p class="text-lg font-bold text-emerald-600">{{ \App\Models\Withdrawal::where('status', 'completed')->count() }}</p>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg border border-green-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 rounded-lg border border-red-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Request</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">User / Penjual</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tujuan Transfer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nominal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($withdrawals as $wd)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                            {{ $wd->created_at->format('d M Y') }}<br>
                            <span class="text-[10px]">{{ $wd->created_at->format('H:i') }} WIB</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-xs mr-3">
                                    {{ substr($wd->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-slate-900">{{ $wd->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $wd->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-700">{{ $wd->bank_name }}</div>
                            <div class="text-sm text-slate-600 font-mono">{{ $wd->account_number }}</div>
                            <div class="text-xs text-slate-400">a.n {{ $wd->account_holder }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-indigo-700">Rp {{ number_format($wd->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($wd->status == 'pending')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                    MENUNGGU
                                </span>
                            @elseif($wd->status == 'completed')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                    SELESAI
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                    DITOLAK
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @if($wd->status == 'pending')
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="reject({{ $wd->id }})" 
                                        wire:confirm="Yakin ingin menolak? Saldo akan dikembalikan ke user."
                                        class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors text-xs font-bold">
                                        Tolak
                                    </button>
                                    
                                    <button wire:click="markAsCompleted({{ $wd->id }})" 
                                        wire:confirm="Pastikan Anda sudah mentransfer dana ke rekening user. Lanjutkan?"
                                        class="text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 rounded-lg transition-colors text-xs font-bold shadow-sm">
                                        Setujui (Sudah Transfer)
                                    </button>
                                </div>
                            @else
                                <span class="text-slate-400 text-xs italic">Tidak ada aksi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                            <p>Tidak ada data penarikan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $withdrawals->links() }}
        </div>
    </div>
</div>