<?php

namespace App\Livewire\Transaction;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Buat Transaksi Baru')]
class Create extends Component
{
    // Properti Form
    public $sellerEmail; // Digunakan sebagai email pihak lawan (counterparty)
    public $amount;
    public $description;

    // Data Pengecekan Pihak Lawan
    public $sellerId;
    public $sellerName;
    public $error = null;
    
    // UI Logic: TRUE jika user yang sedang login adalah Pembeli (pihak yang akan membayar)
    public $isBuyerRole = true; 

    protected $rules = [
        // Validasi: Email pihak lawan harus ada di tabel users
        'sellerEmail' => 'required|email|exists:users,email',
        'amount' => 'required|integer|min:1000',
        'description' => 'required|string|max:500',
    ];

    private function generateUniqueCode(): string
    {
        // Contoh sederhana, pastikan ini unik di lingkungan produksi
        return 'TRX-' . strtoupper(substr(uniqid(), 8)); 
    }

    /**
     * Dijalankan saat properti sellerEmail diperbarui (real-time check).
     */
    public function updatedSellerEmail()
    {
        $this->error = null;
        $this->sellerId = null;
        $this->sellerName = null;
        
        if (empty($this->sellerEmail)) {
            return;
        }

        $counterparty = User::where('email', $this->sellerEmail)->first();

        if ($counterparty) {
            if ($counterparty->id === Auth::id()) {
                $this->error = 'Tidak dapat bertransaksi dengan akun Anda sendiri.';
            } else {
                $this->sellerId = $counterparty->id; // ID Pihak Lawan
                $this->sellerName = $counterparty->name;
            }
        }
    }

    /**
     * Menyimpan transaksi baru, menentukan Buyer/Seller berdasarkan pilihan peran ($isBuyerRole).
     */
    public function store()
    {
        $this->validate();

        if (!$this->sellerId) {
            $this->error = 'Email pihak lawan tidak valid atau tidak ditemukan.';
            return;
        }
        
        // --- Tentukan Peran Transaksi Berdasarkan Pilihan User ---
        if ($this->isBuyerRole) {
            // User (Auth::id()) memilih sebagai Buyer, Pihak Lawan ($this->sellerId) adalah Seller
            $buyer_id = Auth::id();
            $seller_id = $this->sellerId;
        } else {
            // User (Auth::id()) memilih sebagai Seller, Pihak Lawan ($this->sellerId) adalah Buyer
            $buyer_id = $this->sellerId;
            $seller_id = Auth::id();
        }
        
        // Model Transaction akan menghitung admin_fee dan total_amount secara otomatis
        $transaction = Transaction::create([
            'code' => $this->generateUniqueCode(),
            'buyer_id' => $buyer_id, 
            'seller_id' => $seller_id, 
            'description' => $this->description,
            'amount' => $this->amount, 
            'status' => 'pending',
        ]);

        return redirect()->route('transaction.show', $transaction->code);
    }

    public function render()
    {
        return view('livewire.transaction.create');
    }
}