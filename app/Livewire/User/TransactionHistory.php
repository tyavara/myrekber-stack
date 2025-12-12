<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Riwayat Transaksi')]
class TransactionHistory extends Component
{
    use WithPagination;

    public $filter = 'all'; // all, pending, process, completed, cancelled
    public $search = '';    // Fitur pencarian baru

    public function setFilter($val)
    {
        $this->filter = $val;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage(); // Reset page saat ngetik search
    }

    public function render()
    {
        $userId = Auth::id();

        $transactions = Transaction::query()
            // Ambil transaksi milik user (Buyer ATAU Seller)
            ->where(function($query) use ($userId) {
                $query->where('buyer_id', $userId)
                      ->orWhere('seller_id', $userId);
            })
            // Logic Search
            ->when($this->search, function($q) {
                $q->where(function($sub) {
                    $sub->where('code', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            // Logic Filter Tab
            ->when($this->filter == 'pending', function($q) {
                $q->where('status', 'pending');
            })
            ->when($this->filter == 'process', function($q) {
                $q->whereIn('status', ['paid', 'sent']);
            })
            ->when($this->filter == 'completed', function($q) {
                $q->where('status', 'completed');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.user.transaction-history', [
            'transactions' => $transactions
        ]);
    }
}