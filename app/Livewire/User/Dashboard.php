<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Dashboard User')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Query Dasar: Ambil transaksi dimana user adalah Pembeli ATAU Penjual
        $baseQuery = Transaction::where(function($q) use ($userId) {
            $q->where('buyer_id', $userId)
              ->orWhere('seller_id', $userId);
        });

        // 1. TRANSAKSI BERLANGSUNG (Ongoing)
        // Muncul terus sampai statusnya 'completed' atau 'cancelled'
        $ongoing = (clone $baseQuery)
            ->whereNotIn('status', ['completed', 'cancelled']) 
            ->latest()
            ->get();

        // 2. RIWAYAT TERAKHIR (History)
        // Hanya yang sudah selesai atau batal
        $history = (clone $baseQuery)
            ->whereIn('status', ['completed', 'cancelled'])
            ->latest()
            ->take(5) // Ambil 5 terakhir saja untuk dashboard
            ->get();

        return view('livewire.user.dashboard', [
            'user' => $user,
            'ongoing' => $ongoing,
            'history' => $history
        ]);
    }
}