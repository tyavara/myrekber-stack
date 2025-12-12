<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // --- CASTS & ENKRIPSI ---
    protected $casts = [
        'product_data' => 'encrypted', 
        'sent_at' => 'datetime',
    ];

    // --- MUTATOR UNTUK BIAYA ADMIN ---
    /**
     * Otomatis menghitung biaya admin dan total_amount saat 'amount' diisi.
     */
    public function setAmountAttribute($value)
    {
        // 1. Tetapkan nilai amount (harga asli produk)
        $this->attributes['amount'] = $value;
        
        // 2. Tentukan Biaya Admin (5%)
        $adminFeePercentage = 0.05; 
        $adminFee = floor($value * $adminFeePercentage); // Gunakan floor untuk membulatkan ke bawah (integer)
        
        // 3. Tetapkan nilai Biaya Admin dan Total Tagihan
        $this->attributes['admin_fee'] = $adminFee;
        $this->attributes['total_amount'] = $value + $adminFee;
    }

    // --- RELATIONS ---
    
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TransactionMessage::class);
    }
}