<div>
    <x-slot name="title">My Dashboard</x-slot>

    <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg mb-8">
        <h2 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}! 👋</h2>
        <p class="opacity-90 mt-1">Selamat datang di panel transaksi Anda.</p>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('transaction.create') }}" class="px-4 py-2 bg-white text-indigo-600 font-bold rounded-lg text-sm hover:bg-indigo-50 transition">
                + Buat Transaksi Baru
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="text-slate-500 text-sm font-medium">Transaksi Berjalan</h3>
            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ \App\Models\Transaction::where(function($q) {
                    $q->where('buyer_id', auth()->id())->orWhere('seller_id', auth()->id());
                })->whereIn('status', ['pending', 'paid', 'sent'])->count() }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="text-slate-500 text-sm font-medium">Transaksi Selesai</h3>
            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ \App\Models\Transaction::where(function($q) {
                    $q->where('buyer_id', auth()->id())->orWhere('seller_id', auth()->id());
                })->where('status', 'completed')->count() }}
            </p>
        </div>
    </div>
</div>