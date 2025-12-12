<div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8 pb-24">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Riwayat Transaksi</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau semua aktivitas jual beli Anda.</p>
        </div>
        
        <a href="{{ route('transaction.create') }}" class="flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Transaksi
        </a>
    </div>

    <div class="sticky top-16 z-10 bg-slate-50/95 backdrop-blur-sm py-2 mb-6 space-y-4">
        
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" 
                class="block w-full pl-10 pr-3 py-3 border-none rounded-xl text-sm bg-white shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 placeholder:text-slate-400" 
                placeholder="Cari kode invoice atau nama barang...">
        </div>

        <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide -mx-4 px-4 md:mx-0 md:px-0">
            @php
                $tabs = [
                    'all' => 'Semua',
                    'pending' => 'Menunggu',
                    'process' => 'Diproses',
                    'completed' => 'Selesai'
                ];
            @endphp

            @foreach($tabs as $key => $label)
                <button wire:click="setFilter('{{ $key }}')" 
                    class="px-5 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                    {{ $filter === $key 
                        ? 'bg-slate-800 text-white border-slate-800 shadow-md' 
                        : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($transactions as $trx)
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all relative group overflow-hidden">
                
                <div class="absolute left-0 top-0 bottom-0 w-1 
                    @if($trx->status == 'completed') bg-emerald-500
                    @elseif($trx->status == 'pending') bg-amber-400
                    @elseif(in_array($trx->status, ['paid', 'sent'])) bg-indigo-500
                    @else bg-slate-300 @endif">
                </div>

                <div class="pl-2">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-[10px] text-slate-400 font-mono mb-0.5">#{{ $trx->code }}</p>
                            <p class="text-xs font-medium text-slate-500">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        
                        @if($trx->buyer_id == auth()->id())
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                PEMBELI
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[10px] font-bold bg-purple-50 text-purple-600 border border-purple-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                PENJUAL
                            </span>
                        @endif
                    </div>

                    <div class="mb-4">
                        <h3 class="font-bold text-slate-800 text-sm md:text-base line-clamp-1 mb-1 group-hover:text-indigo-600 transition-colors">
                            {{ Str::limit(explode("\n", $trx->description)[0], 50) }}
                        </h3>
                        <p class="font-bold text-lg text-slate-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-50">
                        
                        <div>
                            @if($trx->status == 'pending')
                                <span class="flex items-center gap-1.5 text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                </span>
                            @elseif($trx->status == 'paid')
                                <span class="flex items-center gap-1.5 text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Diproses
                                </span>
                            @elseif($trx->status == 'sent')
                                <span class="flex items-center gap-1.5 text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Dikirim
                                </span>
                            @elseif($trx->status == 'completed')
                                <span class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Selesai
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('transaction.show', $trx->code) }}" class="text-xs font-bold text-indigo-600 hover:bg-indigo-50 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                            Detail
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 py-12 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-slate-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Tidak ada transaksi ditemukan</h3>
                <p class="text-sm text-slate-500 max-w-xs mt-1">Coba ubah filter atau kata kunci pencarian Anda.</p>
                <button wire:click="setFilter('all')" class="mt-4 text-sm font-bold text-indigo-600 hover:underline">
                    Reset Filter
                </button>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $transactions->links() }}
    </div>
</div>