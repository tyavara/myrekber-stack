<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Hash;

class Wallet extends Component
{
    use WithPagination;

    // Inisialisasi KOSONG
    public $bank_name = '';
    public $account_number = '';
    public $account_name = ''; // Biarkan kosong
    public $amount = '';
    public $pin = ''; // Biarkan kosong

    protected $rules = [
        'bank_name' => 'required',
        'account_number' => 'required|numeric',
        'account_name' => 'required|string|min:3',
        'amount' => 'required|numeric|min:50000',
        'pin' => 'required|numeric|digits:6',
    ];

    public function mount()
    {
        // Jangan mengisi $this->account_name di sini.
        // Biarkan kosong agar form bersih saat refresh.
    }

    public function requestWithdrawal()
    {
        $this->validate();

        $user = auth()->user();

        // 1. Cek PIN
        // Asumsi Anda menyimpan PIN di kolom 'security_pin' pada tabel users
        // Jika belum ada PIN, Anda mungkin perlu logic pengecekan password
        if (!Hash::check($this->pin, $user->security_pin)) {
            $this->addError('pin', 'PIN Keamanan salah.');
            return;
        }

        // 2. Cek Saldo
        if ($user->balance < $this->amount) {
            $this->addError('amount', 'Saldo tidak mencukupi.');
            return;
        }

        // 3. Proses Transaksi (Database Transaction)
        \DB::transaction(function () use ($user) {
            // Kurangi Saldo User
            $user->decrement('balance', $this->amount);

            // Buat Record Withdrawal
            Withdrawal::create([
                'user_id' => $user->id,
                'bank_name' => $this->bank_name,
                'account_number' => $this->account_number,
                'account_name' => $this->account_name,
                'amount' => $this->amount,
                'status' => 'pending',
            ]);
        });

        // 4. Reset Form
        $this->reset(['bank_name', 'account_number', 'account_name', 'amount', 'pin']);
        
        session()->flash('message', 'Permintaan penarikan berhasil diajukan.');
    }

    public function render()
    {
        $withdrawals = Withdrawal::where('user_id', auth()->id())
            ->latest()
            ->paginate(5);

        return view('livewire.user.wallet', [
            'withdrawals' => $withdrawals
        ]);
    }
}