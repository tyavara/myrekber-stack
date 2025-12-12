<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AutoCompleteTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:auto-complete-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    // Cari transaksi status 'sent' yang sudah lewat 2 hari
    $transactions = \App\Models\Transaction::where('status', 'sent')
        ->where('sent_at', '<=', now()->subDays(2))
        ->get();

    foreach ($transactions as $trx) {
        $trx->update(['status' => 'completed']);
        
        // Log pesan sistem
        \App\Models\TransactionMessage::create([
            'transaction_id' => $trx->id,
            'user_id' => 1,
            'message' => 'Otomatis diselesaikan oleh sistem (batas waktu 2x24 jam berakhir).',
            'is_system' => true
        ]);
    }
}
}
