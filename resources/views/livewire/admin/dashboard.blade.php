<div class="min-h-screen bg-slate-50/80 pb-20 selection:bg-indigo-100 selection:text-indigo-700">
    
    <div class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between h-auto md:h-20 py-4 md:py-0 gap-4">
                
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                        Dashboard <span class="text-indigo-600">Admin</span>
                    </h1>
                    <p class="text-xs font-medium text-slate-500">Overview sistem & validasi transaksi.</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden md:block text-right">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Waktu Indonesia</p>
                        <p class="text-xs font-mono font-bold text-slate-700">{{ now()->setTimezone('Asia/Jakarta')->format('d M Y • H:i') }} WIB</p>
                    </div>
                    <div class="h-8 w-px bg-slate-200 hidden md:block"></div>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold shadow-sm">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        System Live
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <a href="{{ route('users') }}" class="group relative overflow-hidden bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:shadow-indigo-100/50 hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $totalUsers }}</p>
                        <p class="text-sm font-medium text-slate-400">Total Pengguna</p>
                    </div>
                </div>
            </a>

            <div class="group relative overflow-hidden bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:shadow-amber-100/50 hover:-translate-y-1 transition-all duration-300 cursor-default">
                <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $activeTrx }}</p>
                        <p class="text-sm font-medium text-slate-400">Transaksi Aktif</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.withdrawals') }}" class="group relative overflow-hidden bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:shadow-emerald-100/50 hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $pendingWithdrawals }}</p>
                        <p class="text-sm font-medium text-slate-400">Permintaan Tarik</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between px-1">
                    <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                        🔥 Perlu Perhatian
                        @if($ongoing->where('status', 'verification')->count() > 0)
                            <span class="flex h-2 w-2 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                        @endif
                    </h3>
                    <div class="text-xs font-medium text-slate-400 bg-white px-3 py-1 rounded-full border border-slate-100 shadow-sm">
                        {{ $ongoing->count() }} Transaksi Berjalan
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($ongoing as $trx)
                        <div class="group bg-white rounded-3xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden
                            {{ $trx->status == 'verification' ? 'ring-2 ring-rose-100 bg-rose-50/30' : '' }}">
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="font-mono text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-lg border border-slate-200">#{{ $trx->code }}</span>
                                        <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $trx->updated_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <h4 class="font-bold text-slate-800 text-sm sm:text-base line-clamp-1 group-hover:text-indigo-600 transition-colors">
                                        {{ $trx->description }}
                                    </h4>

                                    <div class="flex items-center gap-2 mt-2 text-xs text-slate-500">
                                        <div class="flex items-center gap-1 bg-slate-50 px-2 py-1 rounded-md border border-slate-100">
                                            <span class="font-bold text-slate-700">{{ $trx->buyer->name }}</span>
                                            <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                            <span class="font-bold text-slate-700">{{ $trx->seller->name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-2 w-full sm:w-auto">
                                    <p class="font-extrabold text-slate-900 text-lg">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                                    
                                    @if($trx->status == 'verification')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-lg border border-rose-200 animate-pulse shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            BUTUH VALIDASI
                                        </span>
                                    @elseif($trx->status == 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-600 text-xs font-bold rounded-lg border border-amber-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Bayar
                                        </span>
                                    @elseif($trx->status == 'paid')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-lg border border-indigo-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Diproses Penjual
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-lg border border-blue-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Dikirim
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <a href="{{ route('transaction.show', $trx->code) }}" class="absolute inset-0 z-10"></a>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-16 bg-white rounded-[2rem] border border-dashed border-slate-200">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-slate-500 font-medium">Semua transaksi aman terkendali.</p>
                            <p class="text-xs text-slate-400 mt-1">Belum ada transaksi aktif saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-1 space-y-8">
                
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 text-sm">Permintaan Penarikan</h3>
                        <a href="{{ route('admin.withdrawals') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 hover:underline">Lihat Semua</a>
                    </div>
                    
                    <div class="max-h-[400px] overflow-y-auto custom-scrollbar">
                        <ul class="divide-y divide-slate-50">
                            @forelse($withdrawals as $wd)
                                <li class="p-4 hover:bg-slate-50 transition-colors group cursor-pointer">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                                {{ substr($wd->user->name, 0, 1) }}
                                            </div>
                                            <p class="text-xs font-bold text-slate-800 line-clamp-1">{{ $wd->user->name }}</p>
                                        </div>
                                        <span class="text-[9px] bg-amber-50 text-amber-600 px-1.5 py-0.5 rounded font-bold border border-amber-100">WAIT</span>
                                    </div>
                                    <div class="flex justify-between items-center mt-2 pl-8">
                                        <div class="flex items-center gap-1.5 text-slate-400">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            <p class="text-[10px] font-bold uppercase">{{ $wd->bank_name }}</p>
                                        </div>
                                        <p class="text-sm font-bold text-emerald-600">Rp {{ number_format($wd->amount, 0, ',', '.') }}</p>
                                    </div>
                                </li>
                            @empty
                                <li class="p-8 text-center">
                                    <div class="inline-flex p-3 bg-slate-50 rounded-full mb-2">
                                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="text-xs text-slate-400">Tidak ada permintaan pending.</p>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-sm text-slate-400 uppercase tracking-widest mb-4 px-1">Pintasan</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('users') }}" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all group">
                            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600 group-hover:text-indigo-600">Users</span>
                        </a>
                        <a href="{{ route('admin.support') }}" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all group">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600 group-hover:text-blue-600">Support</span>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all group">
                            <div class="w-10 h-10 bg-slate-50 text-slate-600 rounded-xl flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600 group-hover:text-slate-800">Settings</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>