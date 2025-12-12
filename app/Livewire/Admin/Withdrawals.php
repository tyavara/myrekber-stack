<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Withdrawal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Kelola Penarikan Dana')]
class Withdrawals extends Component
{
    use WithPagination;

    public function markAsCompleted($id)
    {
        $wd = Withdrawal::findOrFail($id);
        if($wd->status != 'pending') return;

        $wd->update(['status' => 'completed']);
        session()->flash('success', 'Penarikan berhasil disetujui.');
    }

    public function reject($id)
    {
        $wd = Withdrawal::findOrFail($id);
        if($wd->status != 'pending') return;

        // Kembalikan Saldo ke User
        $wd->user->increment('balance', $wd->amount);

        $wd->update([
            'status' => 'rejected', 
            'admin_note' => 'Data rekening tidak valid / ditolak Admin.'
        ]);
        session()->flash('error', 'Penarikan ditolak. Saldo dikembalikan ke user.');
    }

    public function render()
    {
        return view('livewire.admin.withdrawals', [
            'withdrawals' => Withdrawal::with('user')->latest()->paginate(10)
        ]);
    }
}