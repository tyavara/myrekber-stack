<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Admin Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        // 1. STATS UTAMA
        // PERBAIKAN: Menghitung semua user yang terdaftar di database
        $totalUsers = User::count(); 
        
        $activeTrx = Transaction::whereNotIn('status', ['completed', 'cancelled', 'rejected'])->count();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        
        // 2. TRANSAKSI "PERLU PERHATIAN" (Semua yang sedang berjalan)
        // Urutkan: Verification (Paling penting buat admin) -> Pending -> Paid -> Sent
        $ongoing = Transaction::whereNotIn('status', ['completed', 'cancelled', 'rejected'])
            ->orderByRaw("FIELD(status, 'verification', 'pending', 'paid', 'sent')")
            ->latest()
            ->get();

        // 3. WITHDRAWAL REQUESTS
        $withdrawals = Withdrawal::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.admin.dashboard', [
            'totalUsers' => $totalUsers,
            'activeTrx' => $activeTrx,
            'pendingWithdrawals' => $pendingWithdrawals,
            'ongoing' => $ongoing,
            'withdrawals' => $withdrawals
        ]);
    }
}