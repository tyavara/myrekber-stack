<?php

namespace App\Livewire\Transaction;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Encryption\DecryptException; 

#[Layout('components.layouts.app')]
#[Title('Ruang Transaksi')]
class Show extends Component
{
    use WithFileUploads;

    public $transaction;
    
    public $newMessage;
    public $attachment;
    
    // Digunakan untuk input form Seller
    public $product_data_input; 
    
    public $isEditingData = false;

    public function mount($code)
    {
        $this->transaction = Transaction::with(['buyer', 'seller', 'messages.user'])
            ->where('code', $code)
            ->firstOrFail();

        $userId = Auth::id();
        
        // Cek Hak Akses
        if ($userId !== $this->transaction->buyer_id && 
            $userId !== $this->transaction->seller_id && 
            Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        // Inisialisasi product_data_input hanya jika user adalah SELLER
        if (Auth::id() === $this->transaction->seller_id) {
            // Data sudah didekripsi otomatis oleh Model Casts
            $this->product_data_input = $this->transaction->product_data;
        } else {
            $this->product_data_input = null; 
        }
    }

    // --- FUNGSI CHAT & SYSTEM MESSAGE ---
    protected function systemMessage($text)
    {
        // Mendapatkan ID Admin untuk pesan sistem (agar user_id tidak NULL)
        $adminUser = User::where('role', 'admin')->first();
        // Menggunakan ID 1 sebagai fallback jika tidak ada admin (untuk menghindari DecryptException pada data lama)
        $adminId = $adminUser ? $adminUser->id : 1; 
        
        $this->transaction->messages()->create([
            'user_id' => $adminId, 
            'message' => $text,
            'is_system' => true,
        ]);
        $this->dispatch('scroll-bottom');
        $this->dispatch('message-sent'); // Tambahan event untuk trigger refresh view
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|max:2048', // Max 2MB
        ]);

        if (!$this->newMessage && !$this->attachment) {
            return;
        }

        $filePath = null;
        if ($this->attachment) {
            $filePath = $this->attachment->store('chat-attachments', 'public');
        }

        $this->transaction->messages()->create([
            'user_id' => Auth::id(),
            'message' => $this->newMessage,
            'attachment' => $filePath,
            'is_system' => false,
        ]);

        $this->reset(['newMessage', 'attachment']);
        $this->dispatch('scroll-bottom');
    }

    // ----------------------------------------------------------------
    // FLOW STATUS TRANSAKSI & AKSI
    // ----------------------------------------------------------------

    public function markAsPaid()
    {
        if (Auth::id() !== $this->transaction->buyer_id) abort(403);
        $this->transaction->update(['status' => 'verification', 'updated_at' => now()]);
        
        // Pesan Sistem Otomatis
        $this->systemMessage("Pembeli telah mengkonfirmasi pembayaran. Status diubah menjadi Verifikasi Admin. Admin, mohon segera cek mutasi.");
        
        session()->flash('success', 'Konfirmasi terkirim. Menunggu verifikasi Admin.');
    }

    public function adminApprovePayment()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $this->transaction->update(['status' => 'paid']);
        
        // Pesan Sistem Otomatis
        $this->systemMessage("Pembayaran DITERIMA! Status diubah menjadi PAID. Dana telah diamankan. Penjual, Anda dapat melanjutkan ke proses pengiriman data produk.");
        
        session()->flash('success', 'Pembayaran divalidasi. Transaksi dilanjutkan.');
    }

    public function sellerSendData()
    {
        if (Auth::id() !== $this->transaction->seller_id) abort(403);
        $this->validate(['product_data_input' => 'required|min:5']);

        $this->transaction->update([
            'status' => 'sent',
            'product_data' => $this->product_data_input, 
            'sent_at' => now(),
        ]);

        // Pesan Sistem Otomatis
        $this->systemMessage("Data produk telah dikirim Penjual dan diamankan di Kotak Rahasia (Secure Box). Pembeli, silakan cek data dan konfirmasi penerimaan.");
        
        $this->isEditingData = false;
    }
    
    public function toggleEditMode()
    {
        if (Auth::id() == $this->transaction->seller_id && $this->transaction->status === 'sent') {
            $this->isEditingData = !$this->isEditingData;
            if ($this->isEditingData) {
                $this->product_data_input = $this->transaction->product_data;
            }
        } else {
            session()->flash('error', 'Tidak dapat mengedit data. Status transaksi sudah berubah.');
        }
    }

    public function updateProductData()
    {
        if (Auth::id() !== $this->transaction->seller_id || $this->transaction->status !== 'sent') abort(403);
        $this->validate(['product_data_input' => 'required|min:5']);

        $this->transaction->update([
            'product_data' => $this->product_data_input,
            'updated_at' => now(),
        ]);

        // Pesan Sistem Otomatis
        $this->systemMessage("Penjual melakukan koreksi/update pada data produk di Secure Box.");
        
        $this->isEditingData = false;
        session()->flash('success', 'Data produk berhasil diperbarui.');
    }

    public function buyerConfirm()
    {
        if (Auth::id() !== $this->transaction->buyer_id) abort(403);
        $this->transaction->update(['status' => 'completed']);
        $seller = $this->transaction->seller;
        $seller->increment('balance', $this->transaction->amount);
        
        // Pesan Sistem Otomatis
        $this->systemMessage("Transaksi Selesai! Pembeli mengkonfirmasi penerimaan. Dana Rp " . number_format($this->transaction->amount) . " telah diteruskan ke Dompet Penjual.");
        
        session()->flash('success', 'Transaksi berhasil diselesaikan.');
    }
    
    public function buyerComplain()
    {
        if (Auth::id() !== $this->transaction->buyer_id) abort(403);
        if ($this->transaction->status !== 'sent') {
             session()->flash('error', 'Komplain hanya bisa diajukan saat produk sudah dikirim oleh penjual.');
             return;
        }
        
        // Pesan Sistem Otomatis
        $this->systemMessage("🚨 KOMPLAIN DIAJUKAN oleh Pembeli! Produk tidak sesuai/bermasalah. Admin, mohon segera mediasi di kolom chat.");
        
        // Pesan Buyer di chat
        $this->transaction->messages()->create([
            'user_id' => Auth::id(),
            'message' => 'Saya mengajukan komplain karena data produk tidak sesuai. Mohon bantuan Admin!',
            'is_system' => false
        ]);

        session()->flash('warning', 'Komplain Anda telah dicatat. Admin akan segera memediasi di kolom chat.');
        $this->dispatch('scroll-bottom');
    }
    
    public function render()
    {
        return view('livewire.transaction.show');
    }
}