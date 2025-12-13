<?php

namespace App\Livewire\Transaction;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Setting; // Tambahkan Model Setting
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Buat Transaksi Baru')]
class Create extends Component
{
    // Properti Form
    public $sellerEmail;
    public $amount;
    public $description;

    // Data Pengecekan Pihak Lawan
    public $sellerId;
    public $sellerName;
    public $error = null;
    
    public $isBuyerRole = true; 

    // Cache Pengaturan Biaya
    public $feeSettings = [];

    protected $rules = [
        'sellerEmail' => 'required|email|exists:users,email',
        'amount' => 'required|integer|min:1000',
        'description' => 'required|string|max:500',
    ];

    public function mount()
    {
        // Ambil Pengaturan Biaya dari Database saat Load
        $this->feeSettings = [
            'type' => Setting::where('key', 'admin_fee_type')->value('value') ?? 'percentage',
            'value' => (float) (Setting::where('key', 'admin_fee_value')->value('value') ?? 5),
            'scaling_nominal' => (float) (Setting::where('key', 'admin_scaling_nominal')->value('value') ?? 0),
            'scaling_threshold' => (float) (Setting::where('key', 'admin_scaling_threshold')->value('value') ?? 1000000),
        ];
    }

    // Fungsi Helper untuk Menghitung Biaya (Dipanggil di View & Store)
    public function calculateAdminFee($amount)
    {
        $amount = (int) $amount;
        if ($amount <= 0) return 0;

        switch ($this->feeSettings['type']) {
            case 'fixed':
                return $this->feeSettings['value'];
            
            case 'scaling':
                $threshold = $this->feeSettings['scaling_threshold'] ?: 1; // Hindari pembagian 0
                return ceil($amount / $threshold) * $this->feeSettings['scaling_nominal'];
            
            case 'percentage':
            default:
                return floor($amount * ($this->feeSettings['value'] / 100));
        }
    }

    private function generateUniqueCode(): string
    {
        return 'TRX-' . strtoupper(substr(uniqid(), 8)); 
    }

    public function updatedSellerEmail()
    {
        $this->error = null;
        $this->sellerId = null;
        $this->sellerName = null;
        
        if (empty($this->sellerEmail)) return;

        $counterparty = User::where('email', $this->sellerEmail)->first();

        if ($counterparty) {
            if ($counterparty->id === Auth::id()) {
                $this->error = 'Tidak dapat bertransaksi dengan akun Anda sendiri.';
            } else {
                $this->sellerId = $counterparty->id; 
                $this->sellerName = $counterparty->name;
            }
        }
    }

    public function store()
    {
        $this->validate();

        if (!$this->sellerId) {
            $this->error = 'Email pihak lawan tidak valid atau tidak ditemukan.';
            return;
        }
        
        if ($this->isBuyerRole) {
            $buyer_id = Auth::id();
            $seller_id = $this->sellerId;
        } else {
            $buyer_id = $this->sellerId;
            $seller_id = Auth::id();
        }
        
        // Simpan Transaksi
        $transaction = Transaction::create([
            'code' => $this->generateUniqueCode(),
            'buyer_id' => $buyer_id, 
            'seller_id' => $seller_id, 
            'description' => $this->description,
            'amount' => $this->amount, 
            // Pastikan Anda menyimpan nilai fee yang dihitung di sini jika tabel transaksi punya kolom admin_fee
            // 'admin_fee' => $this->calculateAdminFee($this->amount), 
            'status' => 'pending',
        ]);

        return redirect()->route('transaction.show', $transaction->code);
    }

    public function render()
    {
        return view('livewire.transaction.create');
    }
}