<div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-8 pb-32 lg:pb-10">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 flex flex-col justify-center space-y-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ explode(' ', $user->name)[0] }}! 👋
                </h1>
                <p class="text-slate-500 mt-1 text-sm md:text-base">
                    Selamat datang kembali. Anda memiliki <strong class="text-indigo-600">{{ $ongoing->count() }} transaksi aktif</strong> yang sedang berjalan saat ini.
                </p>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-indigo-900 to-violet-800 rounded-3xl p-6 text-white shadow-xl shadow-indigo-200/50 relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-colors"></div>
                
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-indigo-200 text-xs font-bold tracking-widest uppercase">Saldo Dompet</p>
                        <div class="p-1.5 bg-white/10 rounded-lg backdrop-blur-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold tracking-tight mb-6">Rp {{ number_format($user->balance, 0, ',', '.') }}</h2>
                    <div class="flex gap-3">
                        <a href="{{ route('user.wallet') }}" class="flex-1 bg-white/10 hover:bg-white/20 py-2 px-4 rounded-xl text-xs font-bold text-center border border-white/10 transition">Riwayat</a>
                        <a href="{{ route('user.wallet') }}" class="flex-1 bg-white text-indigo-900 hover:bg-indigo-50 py-2 px-4 rounded-xl text-xs font-bold text-center shadow-lg transition">Tarik Dana</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4" x-data>
        <a href="{{ route('transaction.create') }}" class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center gap-3 text-center group">
            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <span class="text-xs font-bold text-slate-700">Buat Transaksi</span>
        </a>
        <a href="{{ route('user.transactions') }}" class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center gap-3 text-center group">
            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <span class="text-xs font-bold text-slate-700">Riwayat</span>
        </a>
        <button @click="$dispatch('open-support-chat')" class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center gap-3 text-center group w-full">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="text-xs font-bold text-slate-700">Chat Admin</span>
        </button>
        <a href="{{ route('user.security') }}" class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center gap-3 text-center group">
            <div class="w-10 h-10 bg-slate-50 text-slate-600 rounded-full flex items-center justify-center group-hover:bg-slate-800 group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <span class="text-xs font-bold text-slate-700">Keamanan Akun</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-5">
            <h3 class="font-bold text-lg text-slate-800">Transaksi Berlangsung</h3>

            @forelse($ongoing as $trx)
                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all relative overflow-hidden group">
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 
                        @if($trx->status == 'pending') bg-amber-400 
                        @elseif($trx->status == 'verification') bg-amber-600 
                        @elseif($trx->status == 'paid') bg-indigo-500 
                        @elseif($trx->status == 'sent') bg-blue-500 
                        @endif">
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pl-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-50 px-1.5 py-0.5 rounded">#{{ $trx->code }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider
                                    @if($trx->buyer_id == auth()->id()) bg-blue-50 text-blue-600 border border-blue-100
                                    @else bg-purple-50 text-purple-600 border border-purple-100 @endif">
                                    {{ $trx->buyer_id == auth()->id() ? 'Pembelian' : 'Penjualan' }}
                                </span>
                            </div>
                            <h4 class="font-bold text-slate-800 text-sm sm:text-base line-clamp-1 group-hover:text-indigo-600 transition-colors">
                                {{ Str::limit(explode("\n", $trx->description)[0], 60) }}
                            </h4>
                            <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">Update: {{ $trx->updated_at->diffForHumans() }}</p>
                        </div>

                        <div class="text-right flex flex-col items-end gap-2 w-full sm:w-auto">
                            <p class="font-bold text-slate-800 text-lg">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                            @if($trx->status == 'pending')
                                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-100">Menunggu Bayar</span>
                            @elseif($trx->status == 'verification')
                                <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2.5 py-1 rounded-lg border border-amber-200 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Cek Admin
                                </span>
                            @elseif($trx->status == 'paid')
                                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100">Diproses</span>
                            @elseif($trx->status == 'sent')
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100">Dikirim</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('transaction.show', $trx->code) }}" class="absolute inset-0 z-10 focus:outline-none"></a>
                </div>
            @empty
                <div class="bg-slate-50 rounded-2xl p-8 text-center border-2 border-dashed border-slate-200">
                    <p class="text-slate-500 font-medium text-sm">Tidak ada transaksi aktif.</p>
                    <a href="{{ route('transaction.create') }}" class="text-indigo-600 text-sm font-bold hover:underline mt-2 inline-block relative z-20">Mulai Transaksi Baru</a>
                </div>
            @endforelse
        </div>

        <div class="lg:col-span-1 space-y-4">
            <h3 class="font-bold text-lg text-slate-800">Riwayat Terakhir</h3>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <ul class="divide-y divide-slate-50">
                    @forelse($history as $hist)
                        <li>
                            <a href="{{ route('transaction.show', $hist->code) }}" class="block p-4 hover:bg-slate-50 transition-colors group">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-xs font-bold text-slate-800 line-clamp-1 group-hover:text-indigo-600 transition-colors w-2/3">
                                        {{ Str::limit(explode("\n", $hist->description)[0], 25) }}
                                    </p>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border {{ $hist->status == 'completed' ? 'bg-green-50 text-green-600 border-green-100' : 'bg-red-50 text-red-500 border-red-100' }}">
                                        {{ $hist->status == 'completed' ? 'SUKSES' : 'BATAL' }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center mt-2">
                                    <p class="text-[10px] text-slate-400">{{ $hist->updated_at->format('d M, H:i') }}</p>
                                    <p class="text-xs font-bold text-slate-600">Rp {{ number_format($hist->amount, 0, ',', '.') }}</p>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="p-8 text-center text-xs text-slate-400 italic">Belum ada riwayat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>